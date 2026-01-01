<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Client::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Status filter
        // if ($request->filled('status')) {
        //     $query->where('status', $request->status);
        // }

        // Get clients with pagination
        $clients = $query->latest()->paginate(10);

        // Stats for dashboard cards
        $totalClients = Client::count();
        // $activeClients = Client::where('status', 'active')->count();
        // $inactiveClients = Client::where('status', 'inactive')->count();
        $newThisMonth = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('pages.clients.client-index', compact(
            'clients',
            'totalClients',
            // 'activeClients',
            // 'inactiveClients',
            'newThisMonth'
        ));
    }

     /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            Client::create($validated);

            return redirect()->route('pages.clients.client-index')
                           ->with('success', 'Client created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('pages.clients.client-index')
                           ->with('error', 'Failed to create client. Please try again.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $client->update($validated);

            return redirect()->route('pages.clients.client-index')
                           ->with('success', 'Client updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('pages.clients.client-index')
                           ->with('error', 'Failed to update client. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        try {
            $client->delete();

            return redirect()->route('pages.clients.client-index')
                           ->with('success', 'Client deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('pages.clients.client-index')
                           ->with('error', 'Failed to delete client. Please try again.');
        }
    }
}
