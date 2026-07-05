<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_create_event_page(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('events.create'))
            ->assertOk()
            ->assertSee('Create New Event');
    }

    public function test_sales_user_can_create_an_event_with_its_client(): void
    {
        $sales = User::factory()->create(['role' => 'Sales', 'is_active' => true]);
        $gm = User::factory()->create(['role' => 'GM', 'is_active' => true]);

        $response = $this->actingAs($sales)->post(route('events.store'), $this->validEventData());

        $event = Event::firstOrFail();
        $response->assertRedirect(route('events.show', $event));
        $this->assertSame('Acme Malaysia', $event->client->client_name);
        $this->assertDatabaseHas('events', ['event_name' => 'Annual Dinner', 'created_by' => $sales->id]);
        $this->assertSame(15000.0, (float) $event->total_price);
        $this->assertDatabaseHas('notifications', ['user_id' => $gm->id, 'type' => 'New Event']);
        $this->assertIsArray(AuditLog::where('table_name', 'events')->where('record_id', $event->id)->firstOrFail()->new_value);
    }

    public function test_overlapping_booking_is_rejected_without_creating_a_client(): void
    {
        $sales = User::factory()->create(['role' => 'Sales', 'is_active' => true]);
        $this->actingAs($sales)->post(route('events.store'), $this->validEventData())->assertRedirect();

        $response = $this->actingAs($sales)->from(route('events.create'))->post(
            route('events.store'),
            [...$this->validEventData(), 'event_name' => 'Conflicting Event']
        );

        $response->assertRedirect(route('events.create'))->assertSessionHasErrors('venue');
        $this->assertDatabaseCount('events', 1);
        $this->assertDatabaseCount('clients', 1);
    }

    private function validEventData(): array
    {
        return [
            'event_name' => 'Annual Dinner',
            'event_type' => 'Dinner',
            'event_date' => '2026-08-20',
            'start_time' => '18:00',
            'end_time' => '23:00',
            'venue' => 'Grand Ballroom',
            'pax_number' => 300,
            'setup_type' => 'Banquet',
            'special_requests' => 'Vegetarian tables',
            'total_price' => 15000,
            'client_name' => 'Acme Malaysia',
            'contact_person' => 'Aina',
            'phone' => '0123456789',
            'email' => 'aina@example.test',
        ];
    }
}
