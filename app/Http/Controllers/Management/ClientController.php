<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $clients = Client::query()->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%'.$request->string('search').'%';
                $query->where(fn ($query) => $query->whereHas('user', fn ($user) => $user->where('name', 'like', $search)->orWhere('email', 'like', $search))
                    ->orWhere('phone', 'like', $search));
            })
            ->latest()->paginate(10)->withQueryString();

        return view('management.clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('management.clients.form', ['client' => new Client, 'user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $client = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
            $user->assignRole('client');

            return $user->client()->create(collect($data)->only(['phone', 'address', 'notes'])->all());
        });

        return redirect()->route('manage.clients.show', $client)->with('status', 'Klien berhasil dibuat dengan akun client.');
    }

    public function show(Client $client): View
    {
        $client->load(['user', 'events' => fn ($query) => $query->with('services')->latest('event_date')]);

        return view('management.clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        $client->load('user');

        return view('management.clients.form', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $this->validated($request, $client, false);
        DB::transaction(function () use ($client, $data) {
            $client->user->update(collect($data)->only(['name', 'email'])->all());
            $client->update(collect($data)->only(['phone', 'address', 'notes'])->all());
        });

        return redirect()->route('manage.clients.show', $client)->with('status', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        if ($client->events()->exists()) {
            return back()->withErrors(['client' => 'Klien memiliki riwayat acara dan tidak dapat dihapus.']);
        }

        DB::transaction(function () use ($client) {
            $user = $client->user;
            $client->delete();
            $user->syncRoles([]);
            $user->syncPermissions([]);
            $user->notifications()->delete();
            $user->delete();
        });

        return redirect()->route('manage.clients.index')->with('status', 'Klien berhasil dihapus.');
    }

    private function validated(Request $request, ?Client $client = null, bool $creating = true): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($client?->user_id)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'password' => [$creating ? 'required' : 'sometimes', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
