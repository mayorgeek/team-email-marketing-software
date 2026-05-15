<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Client;
use App\Models\Mail;
use App\Models\SmtpSetting;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail as MailFacade;
use Illuminate\View\View;

class CampaignController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = Campaign::with(['user', 'mail']);

        if (!$request->user()->is_admin) {
            $query->where('user_id', $request->user()->id);
        }

        $query = $this->applySearch($query, $search, ['name']);
        $query = $this->applySorting($query, $request, ['name', 'status', 'sent_count', 'created_at'], 'created_at', 'desc');
        $campaigns = $query->paginate(20);

        return view('campaigns.index', compact('campaigns', 'request'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $clients = Client::where('user_id', $user->id)->orWhereIn('user_id', function ($q) {
            $q->select('id')->from('users')->where('is_admin', true);
        })->get();

        $mails = Mail::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('is_shared', true);
        })->get();

        $smtpSettings = SmtpSetting::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('is_shared', true);
        })->get();

        return view('campaigns.create', compact('clients', 'mails', 'smtpSettings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mail_id' => ['required', 'exists:mails,id'],
            'smtp_setting_id' => ['nullable', 'exists:smtp_settings,id'],
            'client_ids' => ['required', 'array', 'min:1'],
            'client_ids.*' => ['exists:clients,id'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'draft';
        $validated['total_recipients'] = count($validated['client_ids']);

        $mail = Mail::findOrFail($validated['mail_id']);
        if (!$request->user()->is_admin && $mail->user_id !== $request->user()->id && !$mail->is_shared) {
            return back()->with('error', 'You do not have access to this mail.');
        }

        $campaign = Campaign::create($validated);

        $pivotData = [];
        foreach ($validated['client_ids'] as $clientId) {
            $pivotData[$clientId] = ['status' => 'pending'];
        }
        $campaign->clients()->sync($pivotData);

        $this->logActivity(
            'campaign_created',
            "Created campaign: {$campaign->name}",
            Campaign::class,
            $campaign->id
        );

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campaign created successfully.');
    }

    public function show(Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);
        $campaign->load(['mail', 'smtpSetting', 'clients', 'user']);

        $pendingCount = $campaign->pendingClients()->count();
        $sentCount = $campaign->sentClients()->count();
        $failedCount = $campaign->failedClients()->count();

        return view('campaigns.show', compact('campaign', 'pendingCount', 'sentCount', 'failedCount'));
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        $this->logActivity(
            'campaign_deleted',
            "Deleted campaign: {$campaign->name}",
            Campaign::class,
            $campaign->id
        );

        $campaign->clients()->detach();
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];
        $user = $request->user();

        $query = Campaign::whereIn('id', $ids);
        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        $campaigns = $query->get();

        foreach ($campaigns as $campaign) {
            $campaign->clients()->detach();
            $this->logActivity('campaign_deleted', "Deleted campaign: {$campaign->name}", Campaign::class, $campaign->id);
        }

        Campaign::whereIn('id', $campaigns->pluck('id'))->delete();

        return redirect()->route('campaigns.index')
            ->with('success', count($campaigns) . ' campaigns deleted successfully.');
    }

    public function send(Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        if ($campaign->status !== 'draft') {
            return back()->with('error', 'Campaign has already been sent or is in progress.');
        }

        if (!$campaign->smtpSetting) {
            $defaultSmtp = SmtpSetting::where('is_default', true)->first();
            if (!$defaultSmtp) {
                return back()->with('error', 'No SMTP setting available. Please set a default SMTP or select one.');
            }
            $campaign->smtpSetting()->associate($defaultSmtp);
            $campaign->save();
        }

        $campaign->update(['status' => 'sending', 'sent_count' => 0, 'failed_count' => 0]);

        $this->logActivity(
            'campaign_sent',
            "Started sending campaign: {$campaign->name}",
            Campaign::class,
            $campaign->id
        );

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campaign sending started. Refreshing progress...');
    }

    public function sendBatch(Campaign $campaign, Request $request): JsonResponse
    {
        $this->authorizeAccess($campaign);

        if ($campaign->status === 'draft') {
            return response()->json(['error' => 'Campaign has not been started yet.'], 400);
        }

        $smtp = $campaign->smtpSetting;
        if (!$smtp) {
            return response()->json(['error' => 'No SMTP setting configured.'], 400);
        }

        $batchSize = (int) $request->input('batch_size', 10);

        $pendingClients = $campaign->clients()->wherePivot('status', 'pending')->take($batchSize)->get();

        if ($pendingClients->isEmpty()) {
            $this->finalizeCampaign($campaign);
            $campaign->refresh();
            return response()->json([
                'done' => true,
                'sent_count' => $campaign->sent_count,
                'failed_count' => $campaign->failed_count,
                'total_recipients' => $campaign->total_recipients,
                'status' => $campaign->status,
            ]);
        }

        $sentInBatch = 0;
        $failedInBatch = 0;

        $this->configureMailer($smtp);

        foreach ($pendingClients as $client) {
            try {
                MailFacade::html($campaign->mail->body, function ($message) use ($campaign, $client) {
                    $message->subject($campaign->mail->subject)
                        ->to($client->email, $client->name);
                });

                $campaign->clients()->updateExistingPivot($client->id, [
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
                $campaign->increment('sent_count');
                $sentInBatch++;
            } catch (\Exception $e) {
                $campaign->clients()->updateExistingPivot($client->id, [
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
                $campaign->increment('failed_count');
                $failedInBatch++;
            }
        }

        $campaign->refresh();
        $totalProcessed = $campaign->sent_count + $campaign->failed_count;

        if ($totalProcessed >= $campaign->total_recipients) {
            $this->finalizeCampaign($campaign);
        }

        $campaign->refresh();

        return response()->json([
            'done' => $totalProcessed >= $campaign->total_recipients,
            'sent_in_batch' => $sentInBatch,
            'failed_in_batch' => $failedInBatch,
            'sent_count' => $campaign->sent_count,
            'failed_count' => $campaign->failed_count,
            'total_recipients' => $campaign->total_recipients,
            'progress' => $campaign->total_recipients > 0
                ? round(($campaign->sent_count + $campaign->failed_count) / $campaign->total_recipients * 100)
                : 0,
            'status' => $campaign->status,
        ]);
    }

    protected function configureMailer($smtp): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $smtp->host,
            'mail.mailers.smtp.port' => $smtp->port,
            'mail.mailers.smtp.encryption' => $smtp->encryption,
            'mail.mailers.smtp.username' => $smtp->username,
            'mail.mailers.smtp.password' => $smtp->password,
            'mail.from.address' => $smtp->from_address,
            'mail.from.name' => $smtp->from_name,
        ]);
    }

    protected function finalizeCampaign(Campaign $campaign): void
    {
        if ($campaign->failed_count > 0 && $campaign->sent_count > 0) {
            $campaign->update(['status' => 'partially_failed', 'completed_at' => now()]);
        } elseif ($campaign->failed_count > 0) {
            $campaign->update(['status' => 'failed', 'completed_at' => now()]);
        } else {
            $campaign->update(['status' => 'completed', 'completed_at' => now()]);
        }
    }

    protected function authorizeAccess(Campaign $campaign): void
    {
        $user = request()->user();
        if (!$user->is_admin && $campaign->user_id !== $user->id) {
            abort(403);
        }
    }
}
