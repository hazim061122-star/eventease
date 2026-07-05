<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->text('client_name')->change();
            $table->text('contact_person')->nullable()->change();
            $table->text('phone_number')->nullable()->change();
            $table->text('email')->nullable()->change();
            $table->string('client_name_hash', 64)->nullable()->index();
            $table->string('email_hash', 64)->nullable()->index();
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->text('reference_number')->nullable()->change();
            $table->text('notes')->nullable()->change();
        });

        DB::table('clients')->orderBy('id')->each(function ($client) {
            DB::table('clients')->where('id', $client->id)->update([
                'client_name_hash' => hash('sha256', mb_strtolower(trim($client->client_name))),
                'email_hash' => $client->email ? hash('sha256', mb_strtolower(trim($client->email))) : null,
                'client_name' => Crypt::encryptString($client->client_name),
                'contact_person' => $client->contact_person ? Crypt::encryptString($client->contact_person) : null,
                'phone_number' => $client->phone_number ? Crypt::encryptString($client->phone_number) : null,
                'email' => $client->email ? Crypt::encryptString($client->email) : null,
                'address' => $client->address ? Crypt::encryptString($client->address) : null,
            ]);
        });
        DB::table('payments')->orderBy('id')->each(function ($payment) {
            DB::table('payments')->where('id', $payment->id)->update([
                'reference_number' => $payment->reference_number ? Crypt::encryptString($payment->reference_number) : null,
                'notes' => $payment->notes ? Crypt::encryptString($payment->notes) : null,
            ]);
        });
    }

    public function down(): void
    {
        DB::table('clients')->orderBy('id')->each(function ($client) {
            DB::table('clients')->where('id', $client->id)->update([
                'client_name' => Crypt::decryptString($client->client_name),
                'contact_person' => $client->contact_person ? Crypt::decryptString($client->contact_person) : null,
                'phone_number' => $client->phone_number ? Crypt::decryptString($client->phone_number) : null,
                'email' => $client->email ? Crypt::decryptString($client->email) : null,
                'address' => $client->address ? Crypt::decryptString($client->address) : null,
            ]);
        });
        DB::table('payments')->orderBy('id')->each(function ($payment) {
            DB::table('payments')->where('id', $payment->id)->update([
                'reference_number' => $payment->reference_number ? Crypt::decryptString($payment->reference_number) : null,
                'notes' => $payment->notes ? Crypt::decryptString($payment->notes) : null,
            ]);
        });
        Schema::table('clients', fn (Blueprint $table) => $table->dropColumn(['client_name_hash', 'email_hash']));
    }
};
