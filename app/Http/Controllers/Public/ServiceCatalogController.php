<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public function home(): View
    {
        return view('public.home', ['services' => Service::query()->where('is_active', true)->orderBy('name')->limit(3)->get()]);
    }

    public function index(): View
    {
        return view('public.services.index', ['services' => Service::query()->where('is_active', true)->orderBy('name')->paginate(9)]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('public.services.show', compact('service'));
    }
}
