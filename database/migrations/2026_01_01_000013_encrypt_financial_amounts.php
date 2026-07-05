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
        Schema::table('payments', fn (Blueprint $table) => $table->text('amount')->change());
        Schema::table('events', fn (Blueprint $table) => $table->text('total_price')->nullable()->change());

        DB::table('payments')->orderBy('id')->each(fn ($payment) =>
            DB::table('payments')->where('id', $payment->id)->update(['amount' => Crypt::encryptString((string) $payment->amount)])
        );
        DB::table('events')->whereNotNull('total_price')->orderBy('id')->each(fn ($event) =>
            DB::table('events')->where('id', $event->id)->update(['total_price' => Crypt::encryptString((string) $event->total_price)])
        );
    }

    public function down(): void
    {
        DB::table('payments')->orderBy('id')->each(fn ($payment) =>
            DB::table('payments')->where('id', $payment->id)->update(['amount' => Crypt::decryptString($payment->amount)])
        );
        DB::table('events')->whereNotNull('total_price')->orderBy('id')->each(fn ($event) =>
            DB::table('events')->where('id', $event->id)->update(['total_price' => Crypt::decryptString($event->total_price)])
        );
    }
};
