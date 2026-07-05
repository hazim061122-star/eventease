<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Report;
use App\Models\KpiTarget;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('generator')->orderByDesc('created_at')->paginate(15);
        return view('reports.index', compact('reports'));
    }

    public function dailyForecast(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        $events = Event::with('client')
            ->whereDate('event_date', $date)
            ->where('status', '!=', 'Cancelled')
            ->orderBy('start_time')
            ->get();

        if ($request->boolean('export')) {
            return $this->exportReport('Daily Forecast', $date, $date, 'pdf.daily-forecast', compact('events', 'date'));
        }

        return view('reports.daily-forecast', compact('events', 'date'));
    }

    public function monthlyRevenue(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->month) : Carbon::now();
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $revenueBySales = Payment::with('event.creator')
            ->whereBetween('received_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'Pending')
            ->get()
            ->groupBy(function ($p) {
                return optional(optional($p->event)->creator)->full_name ?? 'Unknown';
            })
            ->map(fn ($group) => $group->sum('amount'));

        if ($request->boolean('export')) {
            return $this->exportReport('Monthly Revenue', $start, $end, 'pdf.monthly-revenue', compact('revenueBySales', 'start', 'end'));
        }

        return view('reports.monthly-revenue', compact('revenueBySales', 'start', 'end'));
    }

    public function kpiReport(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->month) : Carbon::now();
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $dateRange = [$start->toDateString(), $end->toDateString()];

        $totalEvents     = Event::whereBetween('event_date', $dateRange)->count();
        $confirmedEvents = Event::whereBetween('event_date', $dateRange)->where('status', 'Confirmed')->count();
        $tentativeEvents = Event::whereBetween('event_date', $dateRange)->where('status', 'Tentative')->count();
        $completedEvents = Event::whereBetween('event_date', $dateRange)->where('status', 'Completed')->count();
        $cancelledEvents = Event::whereBetween('event_date', $dateRange)->where('status', 'Cancelled')->count();
        $totalRevenue    = Payment::whereBetween('received_date', $dateRange)->where('status', '!=', 'Pending')->get()->sum(fn ($payment) => (float) $payment->amount);
        $target = KpiTarget::firstOrCreate(
            ['month' => $start->format('Y-m')],
            ['revenue_target' => 50000, 'event_target' => 10]
        );

        if ($request->boolean('export')) {
            return $this->exportReport('KPI', $start, $end, 'pdf.kpi-report', compact(
                'totalEvents', 'confirmedEvents', 'totalRevenue', 'target', 'start', 'end'
            ));
        }

        return view('reports.kpi', compact(
            'totalEvents', 'confirmedEvents', 'tentativeEvents',
            'completedEvents', 'cancelledEvents', 'totalRevenue', 'target', 'start', 'end'
        ));
    }

    public function updateKpiTarget(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|date_format:Y-m',
            'revenue_target' => 'required|numeric|min:0',
            'event_target' => 'required|integer|min:1',
        ]);
        $target = KpiTarget::updateOrCreate(['month' => $validated['month']], [...$validated, 'updated_by' => auth()->id()]);
        AuditLog::record('UPDATE', 'kpi_targets', $target->id, null, $target->toArray());
        return back()->with('success', 'KPI target updated.');
    }

    private function exportReport(string $type, $start, $end, string $view, array $data)
    {
        $pdf      = Pdf::loadView($view, $data);
        $filename = strtolower(str_replace(' ', '-', $type)) . '-' . now()->format('Ymd-His') . '.pdf';
        $path     = 'reports/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        $report = Report::create([
            'report_type'    => $type,
            'generated_date' => now()->toDateString(),
            'generated_by'   => auth()->id(),
            'file_path'      => $path,
            'period_start'   => $start instanceof Carbon ? $start->toDateString() : $start,
            'period_end'     => $end instanceof Carbon ? $end->toDateString() : $end,
        ]);

        AuditLog::record('CREATE', 'reports', $report->id, null, $report->toArray());

        return Storage::disk('public')->download($path);
    }
}
