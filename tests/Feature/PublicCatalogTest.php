<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_catalog_are_public_and_only_list_active_services(): void
    {
        Service::create(['name' => 'Photography', 'slug' => 'photography', 'base_price' => 12500000, 'is_active' => true]);
        Service::create(['name' => 'Videography', 'slug' => 'videography', 'base_price' => 15000000, 'is_active' => false]);

        $this->get(route('home'))->assertOk()->assertSee('Kreatipisan')->assertSee('Photography');
        $this->get(route('services.index'))->assertOk()->assertSee('Photography')->assertDontSee('Videography');
        $this->get(route('services.show', 'photography'))->assertOk()->assertSee('Rp 12.500.000');
        $this->get(route('services.show', 'videography'))->assertNotFound();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
