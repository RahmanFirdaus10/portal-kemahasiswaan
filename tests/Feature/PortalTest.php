<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(bool $admin): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => $admin])->save();

        return $user;
    }

    public function test_halaman_publik_bisa_dibuka(): void
    {
        foreach (['/', '/ukm', '/agenda', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_hak_akses_admin(): void
    {
        $this->get('/admin/clubs')->assertRedirect('/login');
        $this->actingAs($this->user(false))->get('/admin/clubs')->assertForbidden();
        $this->actingAs($this->user(true))->get('/admin/clubs')->assertOk();
    }

    public function test_admin_crud_ukm_dan_agenda(): void
    {
        $this->actingAs($this->user(true));

        $this->post('/admin/clubs', ['name' => 'Robotika', 'category' => 'Keilmuan', 'description' => 'Tes'])
            ->assertRedirect('/admin/clubs');
        $club = Club::firstWhere('slug', 'robotika');

        $this->post('/admin/events', [
            'club_id' => $club->id, 'title' => 'Lomba Robot', 'location' => 'Aula',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        ])->assertRedirect('/admin/events');
        $this->get('/agenda')->assertSee('Lomba Robot');
        $this->get('/ukm/robotika')->assertOk()->assertSee('Lomba Robot');

        foreach (['/admin/clubs', "/admin/clubs/{$club->id}/edit", '/admin/events', '/admin/events/create', '/admin/posts', '/admin/posts/create'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->delete("/admin/clubs/{$club->id}")->assertRedirect();
        $this->assertDatabaseCount('club_events', 0);
    }
}
