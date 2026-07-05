<!DOCTYPE html>
<html>
<head>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e293b; }
    h1 { font-size: 16px; color: #1e3a5f; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 4px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    th { background: #f1f5f9; }
</style>
</head>
<body>
    <h1>Daily Banquet Forecast &mdash; {{ $date->format('d F Y') }}</h1>
    <table>
        <tr>
            <th>Time</th>
            <th>Event</th>
            <th>Client</th>
            <th>Venue</th>
            <th>PAX</th>
            <th>Status</th>
        </tr>
        @forelse($events as $event)
        <tr>
            <td>{{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</td>
            <td>{{ $event->event_name }}</td>
            <td>{{ $event->client->client_name ?? '-' }}</td>
            <td>{{ $event->venue }}</td>
            <td>{{ $event->pax_number }}</td>
            <td>{{ $event->status }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#94a3b8;">No events scheduled for this date.</td></tr>
        @endforelse
    </table>
</body>
</html>
