<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/produk');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/penjualan');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/permintaan');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/prediksi');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/laporan');
        $response->assertStatus(200);
    }
}
