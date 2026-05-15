<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Client;
use App\Models\Mail;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->is_admin) {
            return $this->adminDashboard();
        }

        return $this->userDashboard($user);
    }

    protected function adminDashboard(): View
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_clients' => Client::count(),
            'total_campaigns' => Campaign::count(),
            'total_mails' => Mail::count(),
            'total_tickets_open' => Ticket::where('status', '!=', 'closed')->count(),
            'total_sent' => Campaign::sum('sent_count'),
            'total_failed' => Campaign::sum('failed_count'),
        ];

        $recentCampaigns = Campaign::with(['user', 'mail'])
            ->latest()
            ->take(5)
            ->get();

        $recentTickets = Ticket::with('user')
            ->where('status', '!=', 'closed')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recentCampaigns', 'recentTickets'));
    }

    protected function userDashboard($user): View
    {
        $stats = [
            'total_clients' => Client::where('user_id', $user->id)->count(),
            'total_campaigns' => Campaign::where('user_id', $user->id)->count(),
            'total_mails' => Mail::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('is_shared', true);
            })->count(),
            'total_sent' => Campaign::where('user_id', $user->id)->sum('sent_count'),
            'total_failed' => Campaign::where('user_id', $user->id)->sum('failed_count'),
            'total_clients_sent' => DB::table('campaign_client')
                ->join('campaigns', 'campaigns.id', '=', 'campaign_client.campaign_id')
                ->where('campaigns.user_id', $user->id)
                ->where('campaign_client.status', 'sent')
                ->distinct('campaign_client.client_id')
                ->count('campaign_client.client_id'),
        ];

        $recentCampaigns = Campaign::with('mail')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $myClients = $stats['total_clients'];
        $myCampaigns = $stats['total_campaigns'];
        $availableMails = $stats['total_mails'];
        $sentEmails = $stats['total_sent'];
        $failedEmails = $stats['total_failed'];
        $clientsReached = $stats['total_clients_sent'];
        $pendingEmails = $sentEmails > 0 ? Campaign::where('user_id', $user->id)->sum('total_recipients') - Campaign::where('user_id', $user->id)->sum('sent_count') - Campaign::where('user_id', $user->id)->sum('failed_count') : 0;

        return view('dashboard.user', compact(
            'myClients', 'myCampaigns', 'availableMails',
            'sentEmails', 'failedEmails', 'clientsReached',
            'pendingEmails', 'recentCampaigns'
        ));
    }
}
