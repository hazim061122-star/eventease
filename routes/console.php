<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use App\Models\Payment;
use App\Services\SystemNotifier;
use App\Models\Event;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('payments:send-overdue-reminders', function () {
    $payments = Payment::with('event.client.user')
        ->where('status', 'Pending')
        ->whereNotNull('due_date')
        ->whereDate('due_date', '<', today())
        ->whereNull('reminder_sent_at')
        ->get();

    foreach ($payments as $payment) {
        if ($payment->event?->client?->user) {
            SystemNotifier::send(
                $payment->event->client->user,
                'Payment Due',
                "Payment of RM " . number_format($payment->amount, 2) . " for '{$payment->event->event_name}' was due on {$payment->due_date->format('d M Y')}."
            );
        }
        $payment->update(['reminder_sent_at' => now()]);
    }

    $this->info("Sent {$payments->count()} overdue payment reminder(s).");
})->purpose('Send one email and in-app reminder for each overdue pending payment');

Artisan::command('system:backup', function () {
    $directory = storage_path('app/private/backups');
    if (!is_dir($directory)) mkdir($directory, 0755, true);
    $filename = 'eventease-' . now()->format('Ymd-His');

    if (config('database.default') === 'sqlite') {
        copy(config('database.connections.sqlite.database'), "{$directory}/{$filename}.sqlite");
        return $this->info('SQLite backup created.');
    }

    $connection = config('database.connections.' . config('database.default'));
    $binary = file_exists('C:/xampp/mysql/bin/mysqldump.exe') ? 'C:/xampp/mysql/bin/mysqldump.exe' : 'mysqldump';
    $command = sprintf('"%s" --host=%s --port=%s --user=%s %s > "%s"', $binary,
        escapeshellarg($connection['host']), escapeshellarg((string) $connection['port']),
        escapeshellarg($connection['username']), escapeshellarg($connection['database']), "{$directory}/{$filename}.sql");
    $previous = getenv('MYSQL_PWD'); putenv('MYSQL_PWD=' . ($connection['password'] ?? ''));
    exec($command, $output, $code);
    putenv('MYSQL_PWD=' . ($previous ?: ''));
    if ($code !== 0) throw new RuntimeException('Database backup failed.');
    $this->info('MySQL backup created.');
})->purpose('Create a timestamped database backup');

Artisan::command('reports:generate-daily-forecast', function () {
    $date = today();
    $events = Event::with('client')->whereDate('event_date', $date)
        ->where('status', '!=', 'Cancelled')->orderBy('start_time')->get();
    $filename = 'daily-forecast-' . $date->format('Ymd') . '.pdf';
    $path = 'reports/' . $filename;
    Storage::disk('public')->put($path, Pdf::loadView('pdf.daily-forecast', compact('events', 'date'))->output());
    Report::updateOrCreate(
        ['report_type' => 'Daily Forecast', 'period_start' => $date->toDateString(), 'period_end' => $date->toDateString()],
        ['generated_date' => $date->toDateString(), 'generated_by' => null, 'file_path' => $path]
    );
    $this->info("Scheduled forecast generated: {$path}");
})->purpose('Generate and archive today\'s Daily Banquet Forecast PDF');

Schedule::command('payments:send-overdue-reminders')->hourly()->withoutOverlapping();
Schedule::command('system:backup')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('reports:generate-daily-forecast')->dailyAt('00:05')->withoutOverlapping();
