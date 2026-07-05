<!DOCTYPE html>
<html>
<head>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e293b; }
    h1 { font-size: 16px; color: #1e3a5f; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 4px; border-bottom: 1px solid #e2e8f0; text-align: left; }
</style>
</head>
<body>
    <h1>Monthly KPI Sales Report</h1>
    <p>Period: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
    <table>
        <tr><td>Total Events</td><td>{{ $totalEvents }}</td></tr>
        <tr><td>Confirmed Events</td><td>{{ $confirmedEvents }}</td></tr>
        <tr><td>Total Revenue (RM)</td><td>{{ number_format($totalRevenue, 2) }}</td></tr>
        <tr><td>Revenue Target (RM)</td><td>{{ number_format((float) $target->revenue_target, 2) }}</td></tr>
        <tr><td>Revenue Target Achievement</td><td>{{ (float) $target->revenue_target > 0 ? number_format(($totalRevenue / (float) $target->revenue_target) * 100, 1) : 100 }}%</td></tr>
        <tr><td>Event Target</td><td>{{ $target->event_target }}</td></tr>
        <tr><td>Event Target Achievement</td><td>{{ $target->event_target > 0 ? number_format(($totalEvents / $target->event_target) * 100, 1) : 100 }}%</td></tr>
    </table>
</body>
</html>
