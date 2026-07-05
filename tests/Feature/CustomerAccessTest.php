<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_signup_always_creates_an_active_customer_and_links_existing_client_by_email(): void
    {
        $client = Client::create(['client_name' => 'Aina Events', 'email' => 'aina@example.test']);

        $response = $this->post(route('register.submit'), [
            'username' => 'aina',
            'full_name' => 'Aina Abdullah',
            'email' => 'aina@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'Admin',
        ]);

        $response->assertRedirect(route('login'));
        $user = User::where('username', 'aina')->firstOrFail();
        $this->assertSame('Customer', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertSame($user->id, $client->fresh()->user_id);
    }

    public function test_customer_can_only_list_and_view_their_own_events(): void
    {
        $customer = User::factory()->create(['role' => 'Customer']);
        $ownClient = Client::create(['user_id' => $customer->id, 'client_name' => 'Own Client']);
        $otherClient = Client::create(['client_name' => 'Other Client']);
        $ownEvent = $this->createEvent($ownClient, 'My Wedding');
        $otherEvent = $this->createEvent($otherClient, 'Private Conference', 'Ballroom 1');

        $this->actingAs($customer)->get(route('events.index'))
            ->assertOk()
            ->assertSee('My Wedding')
            ->assertDontSee('Private Conference');

        $this->actingAs($customer)->get(route('events.show', $ownEvent))->assertOk()->assertSee('My Wedding');
        $this->actingAs($customer)->get(route('events.show', $otherEvent))->assertForbidden();
        $this->actingAs($customer)->get(route('events.edit', $ownEvent))->assertForbidden();
    }

    private function createEvent(Client $client, string $name, string $venue = 'Grand Ballroom'): Event
    {
        return Event::create([
            'client_id' => $client->id,
            'event_name' => $name,
            'event_type' => 'Wedding',
            'event_date' => '2026-09-10',
            'start_time' => '10:00',
            'end_time' => '15:00',
            'venue' => $venue,
            'pax_number' => 100,
            'status' => 'Confirmed',
        ]);
    }
}
