<?php

namespace App\Http\Controllers;

use App\Imports\ClientsImport;
use App\Models\Client;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ClientController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = Client::with('user');

        if (!$request->user()->is_admin) {
            $query->where('user_id', $request->user()->id);
        }

        $query = $this->applySearch($query, $search, ['name', 'email', 'phone', 'company']);
        $query = $this->applySorting($query, $request, ['name', 'email', 'company', 'created_at'], 'created_at', 'desc');
        $clients = $query->paginate(20);

        return view('clients.index', compact('clients', 'request'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'custom_fields' => ['nullable', 'array'],
        ]);

        $validated['user_id'] = $request->user()->id;

        $client = Client::create($validated);

        $this->logActivity(
            'client_created',
            "Created client: {$client->name}",
            Client::class,
            $client->id
        );

        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    public function show(Client $client): View
    {
        $this->authorizeAccess($client);
        $client->load('campaigns.mail');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        $this->authorizeAccess($client);
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $this->authorizeAccess($client);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'custom_fields' => ['nullable', 'array'],
        ]);

        $client->update($validated);

        $this->logActivity(
            'client_updated',
            "Updated client: {$client->name}",
            Client::class,
            $client->id
        );

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorizeAccess($client);

        $this->logActivity(
            'client_deleted',
            "Deleted client: {$client->name}",
            Client::class,
            $client->id
        );

        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }

    public function importForm(): View
    {
        return view('clients.import');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];
        $user = $request->user();

        $query = Client::whereIn('id', $ids);
        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        $clients = $query->get();

        foreach ($clients as $client) {
            $this->logActivity('client_deleted', "Deleted client: {$client->name}", Client::class, $client->id);
        }

        Client::whereIn('id', $clients->pluck('id'))->delete();

        return redirect()->route('clients.index')
            ->with('success', count($clients) . ' clients deleted successfully.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx,xls'],
        ]);

        Excel::import(new ClientsImport($request->user()->id), $request->file('file'));

        $this->logActivity('clients_imported', 'Imported clients from file');

        return redirect()->route('clients.index')
            ->with('success', 'Clients imported successfully.');
    }

    protected function authorizeAccess(Client $client): void
    {
        if (!request()->user()->is_admin && $client->user_id !== request()->user()->id) {
            abort(403);
        }
    }
}
