<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = $request->input('search');

        $query = Ticket::with('user');

        if (!$user->is_admin) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('assigned_to', $user->id);
            });
        }

        $query = $this->applySearch($query, $search, ['title']);
        $query = $this->applySorting($query, $request, ['title', 'priority', 'status', 'created_at', 'updated_at'], 'created_at', 'desc');
        $tickets = $query->paginate(20);

        return view('tickets.index', compact('tickets', 'request'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'open';

        $ticket = Ticket::create($validated);

        $this->logActivity(
            'ticket_created',
            "Created ticket: {$ticket->title}",
            Ticket::class,
            $ticket->id
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket): View
    {
        $this->authorizeAccess($ticket);
        $ticket->load(['user', 'assignedTo', 'messages.user']);

        $users = null;
        if (request()->user()->is_admin) {
            $users = \App\Models\User::where('is_active', true)->get();
        }

        return view('tickets.show', compact('ticket', 'users'));
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeAccess($ticket);

        $validated = $request->validate([
            'message' => ['required', 'string'],
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        $this->logActivity(
            'ticket_replied',
            "Replied to ticket: {$ticket->title}",
            Ticket::class,
            $ticket->id
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Reply added successfully.');
    }

    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        if (!$request->user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
        ]);

        $ticket->update([
            'assigned_to' => $validated['assigned_to'],
            'status' => 'in_progress',
        ]);

        $this->logActivity(
            'ticket_assigned',
            "Assigned ticket: {$ticket->title}",
            Ticket::class,
            $ticket->id
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket assigned successfully.');
    }

    public function status(Request $request, Ticket $ticket): RedirectResponse
    {
        if (!$request->user()->is_admin && $ticket->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:open,in_progress,resolved,closed'],
        ]);

        $ticket->update(['status' => $validated['status']]);

        $this->logActivity(
            'ticket_status_changed',
            "Changed ticket status: {$ticket->title} to {$validated['status']}",
            Ticket::class,
            $ticket->id
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket status updated.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorizeAccess($ticket);

        $this->logActivity(
            'ticket_deleted',
            "Deleted ticket: {$ticket->title}",
            Ticket::class,
            $ticket->id
        );

        $ticket->messages()->delete();
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];
        $user = $request->user();

        $query = Ticket::with('messages')->whereIn('id', $ids);
        if (!$user->is_admin) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('assigned_to', $user->id);
            });
        }

        $tickets = $query->get();

        foreach ($tickets as $ticket) {
            $this->logActivity('ticket_deleted', "Deleted ticket: {$ticket->title}", Ticket::class, $ticket->id);
        }

        $ticketIds = $tickets->pluck('id');
        TicketMessage::whereIn('ticket_id', $ticketIds)->delete();
        Ticket::whereIn('id', $ticketIds)->delete();

        return redirect()->route('tickets.index')
            ->with('success', count($tickets) . ' tickets deleted successfully.');
    }

    protected function authorizeAccess(Ticket $ticket): void
    {
        $user = request()->user();
        if (!$user->is_admin && $ticket->user_id !== $user->id && $ticket->assigned_to !== $user->id) {
            abort(403);
        }
    }
}
