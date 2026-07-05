<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SystemNotifier
{
    public static function send(User $user, string $type, string $message, ?int $beoId = null): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'message' => $message,
            'related_beo_id' => $beoId,
        ]);

        if (!$user->email) return;

        try {
            Mail::raw($message, fn ($mail) => $mail->to($user->email)->subject("EventEase: {$type}"));
        } catch (\Throwable $exception) {
            Log::warning('EventEase email delivery failed', ['user_id' => $user->id, 'type' => $type, 'error' => $exception->getMessage()]);
        }
    }
}
