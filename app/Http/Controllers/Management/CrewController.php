<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\CrewProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CrewController extends Controller
{
    public function index(Request $request): View
    {
        $crew = CrewProfile::query()->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->string('search').'%';
                $query->where(fn ($query) => $query->where('specialization', 'like', $term)
                    ->orWhere('contact_information', 'like', $term)
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('email', 'like', $term)));
            })
            ->when($request->filled('specialization'), fn ($query) => $query->where('specialization', $request->input('specialization')))
            ->latest()->paginate(10)->withQueryString();
        $specializations = CrewProfile::query()->select('specialization')->distinct()->orderBy('specialization')->pluck('specialization');

        return view('management.crew.index', compact('crew', 'specializations'));
    }

    public function create(): View
    {
        return view('management.crew.form', ['crewProfile' => new CrewProfile, 'user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $profile = DB::transaction(function () use ($data) {
            $user = User::create(collect($data)->only(['name', 'email', 'password'])->all());
            $user->assignRole('crew');

            return $user->crewProfile()->create(collect($data)->only(['specialization', 'address', 'contact_information'])->all());
        });

        return redirect()->route('manage.crew.show', $profile)->with('status', 'Profil dan akun kru berhasil dibuat.');
    }

    public function show(CrewProfile $crew): View
    {
        $crew->load(['user', 'assignments.event' => fn ($query) => $query->latest('event_date')]);

        return view('management.crew.show', ['crewProfile' => $crew]);
    }

    public function edit(CrewProfile $crew): View
    {
        $crew->load('user');

        return view('management.crew.form', ['crewProfile' => $crew, 'user' => $crew->user]);
    }

    public function update(Request $request, CrewProfile $crew): RedirectResponse
    {
        $data = $this->validated($request, $crew);
        DB::transaction(function () use ($crew, $data) {
            $crew->user->update(collect($data)->only(['name', 'email'])->all());
            $crew->update(collect($data)->only(['specialization', 'address', 'contact_information'])->all());
        });

        return redirect()->route('manage.crew.show', $crew)->with('status', 'Profil kru berhasil diperbarui.');
    }

    public function destroy(CrewProfile $crew): RedirectResponse
    {
        if ($crew->assignments()->exists()) {
            return back()->withErrors(['crew' => 'Kru memiliki riwayat penugasan dan tidak dapat dihapus.']);
        }

        DB::transaction(function () use ($crew) {
            $user = $crew->user;
            if ($user->client()->exists()) {
                abort(409, 'Akun ini juga terhubung dengan profil klien.');
            }
            $crew->delete();
            $user->syncRoles([]);
            $user->syncPermissions([]);
            $user->notifications()->delete();
            $user->delete();
        });

        return redirect()->route('manage.crew.index')->with('status', 'Profil dan akun kru berhasil dihapus.');
    }

    private function validated(Request $request, ?CrewProfile $crew = null): array
    {
        $creating = $crew === null;

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($crew?->user_id)],
            'password' => [$creating ? 'required' : 'sometimes', 'string', 'min:8', 'confirmed'],
            'specialization' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_information' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
