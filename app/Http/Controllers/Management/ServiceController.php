<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->input('status') === 'active', fn ($query) => $query->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('management.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('management.services.form', ['service' => new Service]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::create($this->validated($request));

        return redirect()->route('manage.services.show', $service)->with('status', 'Layanan berhasil dibuat.');
    }

    public function show(Service $service): View
    {
        $service->loadCount('events');

        return view('management.services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('management.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('manage.services.show', $service)->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->events()->exists()) {
            $service->update(['is_active' => false]);
            $message = 'Layanan dinonaktifkan karena sudah digunakan pada riwayat acara.';
        } else {
            $service->delete();
            $message = 'Layanan berhasil dihapus.';
        }

        return redirect()->route('manage.services.index')->with('status', $message);
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($service)],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
