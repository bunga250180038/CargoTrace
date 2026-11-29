<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_share_the_same_sidebar(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);

        $routes = [
            'admin.pengguna.index', 'admin.carrier.index', 'admin.location.index',
            'admin.configuration.index', 'admin.log-aktivitas.index', 'admin.notifikasi.index',
            'pengiriman.index', 'pengecualian.index', 'berita.index',
        ];

        foreach ($routes as $name) {
            $html = $this->actingAs($admin)->get(route($name))->assertOk()->getContent();
            $this->assertStringContainsString('class="ctsb"', $html, "Sidebar bersama tidak ada di $name");
            $this->assertStringContainsString(route('admin.carrier.index'), $html, "Menu Carrier tidak ada di $name");
            $this->assertStringContainsString(route('admin.log-aktivitas.index'), $html, "Menu Log tidak ada di $name");
        }
    }
}