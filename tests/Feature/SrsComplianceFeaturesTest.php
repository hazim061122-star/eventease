<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\EventChangeRequest;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SrsComplianceFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_request_but_not_directly_apply_an_event_change(): void
    {
        Mail::fake();
        $customer = User::factory()->create(['role' => 'Customer']);
        User::factory()->create(['role' => 'Sales']);
        $client = Client::create(['user_id' => $customer->id, 'client_name' => 'Secure Client', 'email' => 'secure@example.test']);
        $event = $this->event($client);

        $this->actingAs($customer)->post(route('change-requests.store', $event), [
            'subject' => 'Increase PAX', 'details' => 'Please increase the booking to 150 guests.',
        ])->assertRedirect();

        $request = EventChangeRequest::firstOrFail();
        $this->assertSame('Pending', $request->status);
        $this->assertSame(100, $event->fresh()->pax_number);
    }

    public function test_sales_cannot_create_financial_records_but_accounts_can(): void
    {
        $client = Client::create(['client_name' => 'Finance Client']);
        $event = $this->event($client);
        $sales = User::factory()->create(['role' => 'Sales']);
        $accounts = User::factory()->create(['role' => 'Accounts']);

        $this->actingAs($sales)->get(route('payments.create', $event))->assertForbidden();
        $this->actingAs($accounts)->get(route('payments.create', $event))->assertOk();
    }

    public function test_overdue_command_notifies_customer_once(): void
    {
        Mail::fake();
        $customer = User::factory()->create(['role' => 'Customer']);
        $client = Client::create(['user_id' => $customer->id, 'client_name' => 'Reminder Client']);
        $event = $this->event($client);
        $payment = Payment::create([
            'event_id' => $event->id, 'payment_type' => 'Deposit', 'amount' => 500,
            'status' => 'Pending', 'due_date' => today()->subDay(),
        ]);

        $this->artisan('payments:send-overdue-reminders')->assertSuccessful();
        $this->artisan('payments:send-overdue-reminders')->assertSuccessful();

        $this->assertNotNull($payment->fresh()->reminder_sent_at);
        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_sensitive_client_and_payment_strings_are_encrypted_at_rest(): void
    {
        $client = Client::create(['client_name' => 'Private Name', 'email' => 'private@example.test', 'phone_number' => '0123456789']);
        $event = $this->event($client);
        $payment = Payment::create(['event_id' => $event->id, 'payment_type' => 'Deposit', 'amount' => 100, 'reference_number' => 'SECRET-REF']);

        $rawClient = DB::table('clients')->where('id', $client->id)->first();
        $rawPayment = DB::table('payments')->where('id', $payment->id)->first();
        $this->assertNotSame('Private Name', $rawClient->client_name);
        $this->assertNotSame('private@example.test', $rawClient->email);
        $this->assertNotSame('SECRET-REF', $rawPayment->reference_number);
        $this->assertNotSame('100', $rawPayment->amount);
        $this->assertSame('Private Name', $client->fresh()->client_name);
    }

    private function event(Client $client): Event
    {
        return Event::create([
            'client_id' => $client->id, 'event_name' => 'Compliance Event', 'event_type' => 'Dinner',
            'event_date' => '2026-11-10', 'start_time' => '18:00', 'end_time' => '22:00',
            'venue' => 'Grand Ballroom', 'pax_number' => 100, 'status' => 'Confirmed',
        ]);
    }
}
