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
    <h1>Monthly Revenue by Sales Person</h1>
    <p>Period: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
    <table>
        <tr><th>Sales Person</th><th>Revenue (RM)</th></tr>
        @foreach($revenueBySales as $name => $amount)
        <tr><td>{{ $name }}</td><td>{{ number_format($amount, 2) }}</td></tr>
        @endforeach
    </table>
</body>
</html>
