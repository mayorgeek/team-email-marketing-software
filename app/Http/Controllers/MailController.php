<?php

namespace App\Http\Controllers;

use App\Models\Mail;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MailController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = Mail::with('user');

        if (!$request->user()->is_admin) {
            $query->where(function ($q) use ($request) {
                $q->where('user_id', $request->user()->id)
                    ->orWhere('is_shared', true);
            });
        }

        $query->withCount('campaigns');
        $query = $this->applySearch($query, $search, ['subject']);
        $query = $this->applySorting($query, $request, ['subject', 'is_shared', 'campaigns_count', 'created_at'], 'created_at', 'desc');
        $mails = $query->paginate(20);

        return view('mails.index', compact('mails', 'request'));
    }

    public function create(): View
    {
        return view('mails.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_shared' => ['boolean'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_shared'] = $request->boolean('is_shared');

        $mail = Mail::create($validated);

        $this->logActivity(
            'mail_created',
            "Created mail: {$mail->subject}",
            Mail::class,
            $mail->id
        );

        return redirect()->route('mails.index')
            ->with('success', 'Mail created successfully.');
    }

    public function show(Mail $mail): View
    {
        $this->authorizeAccess($mail);
        $mail->load('campaigns');
        return view('mails.show', compact('mail'));
    }

    public function edit(Mail $mail): View
    {
        $this->authorizeAccess($mail);
        return view('mails.edit', compact('mail'));
    }

    public function update(Request $request, Mail $mail): RedirectResponse
    {
        $this->authorizeAccess($mail);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_shared' => ['boolean'],
        ]);

        $validated['is_shared'] = $request->boolean('is_shared');

        $mail->update($validated);

        $this->logActivity(
            'mail_updated',
            "Updated mail: {$mail->subject}",
            Mail::class,
            $mail->id
        );

        return redirect()->route('mails.index')
            ->with('success', 'Mail updated successfully.');
    }

    public function destroy(Mail $mail): RedirectResponse
    {
        $this->authorizeAccess($mail);

        $this->logActivity(
            'mail_deleted',
            "Deleted mail: {$mail->subject}",
            Mail::class,
            $mail->id
        );

        $mail->delete();

        return redirect()->route('mails.index')
            ->with('success', 'Mail deleted successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];
        $user = $request->user();

        $query = Mail::whereIn('id', $ids);
        if (!$user->is_admin) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $mails = $query->get();

        foreach ($mails as $mail) {
            $this->logActivity('mail_deleted', "Deleted mail: {$mail->subject}", Mail::class, $mail->id);
        }

        Mail::whereIn('id', $mails->pluck('id'))->delete();

        return redirect()->route('mails.index')
            ->with('success', count($mails) . ' mail templates deleted successfully.');
    }

    public function preview(Mail $mail): View
    {
        $this->authorizeAccess($mail);
        return view('mails.preview', compact('mail'));
    }

    public function raw(Mail $mail): \Illuminate\Http\Response
    {
        $this->authorizeAccess($mail);
        return response($mail->body, 200, ['Content-Type' => 'text/html']);
    }

    protected function authorizeAccess(Mail $mail): void
    {
        $user = request()->user();
        if (!$user->is_admin && $mail->user_id !== $user->id && !$mail->is_shared) {
            abort(403);
        }
    }
}
