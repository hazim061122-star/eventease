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
        Schema::table('notifications', fn (Blueprint $table) => $table->longText('message')->change());
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->longText('old_value')->nullable()->change();
            $table->longText('new_value')->nullable()->change();
        });
        Schema::table('event_change_requests', function (Blueprint $table) {
            $table->text('subject')->change();
            $table->longText('details')->change();
            $table->longText('staff_response')->nullable()->change();
        });

        DB::table('notifications')->orderBy('id')->each(fn ($row) =>
            DB::table('notifications')->where('id', $row->id)->update(['message' => Crypt::encryptString($row->message)])
        );
        DB::table('audit_logs')->orderBy('id')->each(fn ($row) =>
            DB::table('audit_logs')->where('id', $row->id)->update([
                'old_value' => $row->old_value ? Crypt::encryptString($row->old_value) : null,
                'new_value' => $row->new_value ? Crypt::encryptString($row->new_value) : null,
            ])
        );
        DB::table('event_change_requests')->orderBy('id')->each(fn ($row) =>
            DB::table('event_change_requests')->where('id', $row->id)->update([
                'subject' => Crypt::encryptString($row->subject),
                'details' => Crypt::encryptString($row->details),
                'staff_response' => $row->staff_response ? Crypt::encryptString($row->staff_response) : null,
            ])
        );
    }

    public function down(): void {}
};
