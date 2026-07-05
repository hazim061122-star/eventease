<!DOCTYPE html>
<html>
<head>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e293b; }
    h1 { font-size: 18px; color: #1e3a5f; margin-bottom: 0; }
    .subtitle { color: #64748b; margin-top: 2px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    td { padding: 6px 4px; border-bottom: 1px solid #e2e8f0; }
    .label { color: #64748b; width: 35%; }
    .section-title { font-size: 13px; font-weight: bold; color: #1e3a5f; margin-top: 18px; margin-bottom: 6px; border-bottom: 2px solid #14b8a6; padding-bottom: 4px; }
    .footer { margin-top: 30px; font-size: 10px; color: #94a3b8; }
</style>
</head>
<body>
    <h1>BANQUET EVENT ORDER</h1>
    <p class="subtitle">Premiera Hotel Kuala Lumpur &mdash; BEO No: {{ $beo->beo_number }}</p>

    <div class="section-title">Event Information</div>
    <table>
        <tr><td class="label">Event Name</td><td>{{ $event->event_name }}</td></tr>
        <tr><td class="label">Event Type</td><td>{{ $event->event_type }}</td></tr>
        <tr><td class="label">Date</td><td>{{ $event->event_date->format('d F Y (l)') }}</td></tr>
        <tr><td class="label">Time</td><td>{{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</td></tr>
        <tr><td class="label">Venue</td><td>{{ $event->venue }}</td></tr>
        <tr><td class="label">Number of Guests (PAX)</td><td>{{ $event->pax_number }}</td></tr>
        <tr><td class="label">Setup Type</td><td>{{ $event->setup_type ?? '-' }}</td></tr>
        @if($event->special_requests)
        <tr><td class="label">Special Requests</td><td>{{ $event->special_requests }}</td></tr>
        @endif
    </table>

    <div class="section-title">Client Information</div>
    <table>
        <tr><td class="label">Client Name</td><td>{{ $event->client->client_name ?? '-' }}</td></tr>
        <tr><td class="label">Contact Person</td><td>{{ $event->client->contact_person ?? '-' }}</td></tr>
        <tr><td class="label">Phone</td><td>{{ $event->client->phone_number ?? '-' }}</td></tr>
        <tr><td class="label">Email</td><td>{{ $event->client->email ?? '-' }}</td></tr>
    </table>

    <div class="footer">
        Generated on {{ $beo->generated_date->format('d F Y, H:i') }} &mdash; EventEase Hotel Event Management System
    </div>
</body>
</html>
