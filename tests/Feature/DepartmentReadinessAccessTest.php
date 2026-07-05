<?php

namespace Tests\Feature;

use App\Models\Beo;
use App\Models\Client;
use App\Models\DepartmentReadiness;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentReadinessAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_operations_user_can_update_only_their_department(): void
    {
        $banquetUser = User::factory()->create(['role' => 'Operations', 'department' => 'Banquet']);
        [$beo, $banquet, $engineering] = $this->readinessRecords();

        $this->actingAs($banquetUser)->patch(route('readiness.status', $banquet), [
            'status' => 'Ready',
            'notes' => 'Tables and chairs completed.',
        ])->assertRedirect();

        $this->assertDatabaseHas('department_readiness', [
            'id' => $banquet->id,
            'status' => 'Ready',
            'notes' => 'Tables and chairs completed.',
            'acknowledged_by' => $banquetUser->id,
        ]);

        $this->actingAs($banquetUser)->patch(route('readiness.status', $engineering), [
            'status' => 'Ready',
        ])->assertForbidden();

        $this->actingAs($banquetUser)->get(route('beo.show', $beo))->assertOk();
    }

    public function test_operations_user_cannot_view_unassigned_beo(): void
    {
        $securityUser = User::factory()->create(['role' => 'Operations', 'department' => 'Security']);
        [$beo] = $this->readinessRecords();

        $this->actingAs($securityUser)->get(route('beo.show', $beo))->assertForbidden();
    }

    private function readinessRecords(): array
    {
        $client = Client::create(['client_name' => 'Demo Client']);
        $event = Event::create([
            'client_id' => $client->id, 'event_name' => 'Demo Event', 'event_type' => 'Dinner',
            'event_date' => '2026-10-01', 'start_time' => '18:00', 'end_time' => '22:00',
            'venue' => 'Grand Ballroom', 'pax_number' => 200, 'status' => 'Confirmed',
        ]);
        $beo = Beo::create(['event_id' => $event->id, 'beo_number' => 'BEO-2026-999']);
        $banquet = DepartmentReadiness::create(['beo_id' => $beo->id, 'department' => 'Banquet']);
        $engineering = DepartmentReadiness::create(['beo_id' => $beo->id, 'department' => 'Engineering']);

        return [$beo, $banquet, $engineering];
    }
}
