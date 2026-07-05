<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Beo;
use App\Models\DepartmentReadiness;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\SystemNotifier;

class DepartmentReadinessController extends Controller
{
    // Screen 7: My Assigned BEOs (Operations staff view)
    public function myBeos(Request $request)
    {
        $department = auth()->user()->department;

        $query = DepartmentReadiness::with('beo.event')
            ->where('department', $department);

        if ($request->get('filter') === 'pending') {
            $query->where('status', 'Pending');
        } elseif ($request->get('filter') === 'acknowledged') {
            $query->whereIn('status', ['Confirmed', 'Ready', 'Need Changes']);
        }

        $items = $query->orderByDesc('created_at')->get();

        $counts = [
            'all' => DepartmentReadiness::where('department', $department)->count(),
            'pending' => DepartmentReadiness::where('department', $department)->where('status', 'Pending')->count(),
            'acknowledged' => DepartmentReadiness::where('department', $department)->whereIn('status', ['Confirmed', 'Ready', 'Need Changes'])->count(),
        ];

        return view('readiness.my-beos', compact('items', 'counts'));
    }

    // Acknowledge receipt of BEO
    public function acknowledge(DepartmentReadiness $readiness)
    {
        $this->authorizeDepartment($readiness);

        $old = $readiness->toArray();
        $readiness->update([
            'acknowledged_date' => now(),
            'acknowledged_by' => auth()->id(),
            'status' => 'Confirmed',
        ]);

        AuditLog::record('UPDATE', 'department_readiness', $readiness->id, $old, $readiness->toArray());

        return back()->with('success', 'BEO acknowledged.');
    }

    // Mark readiness status: Confirmed, Need Changes, Ready
    public function markStatus(Request $request, DepartmentReadiness $readiness)
    {
        $this->authorizeDepartment($readiness);

        $validated = $request->validate([
            'status' => 'required|in:Confirmed,Need Changes,Ready',
            'notes' => 'nullable|string|max:255',
        ]);

        $old = $readiness->toArray();
        $readiness->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $readiness->notes,
            'acknowledged_date' => $readiness->acknowledged_date ?? now(),
            'acknowledged_by' => auth()->id(),
        ]);

        AuditLog::record('UPDATE', 'department_readiness', $readiness->id, $old, $readiness->toArray());

        // Notify the sales coordinator who created the related event
        $beo = $readiness->beo->load('event');
        if ($beo->event->created_by) {
            SystemNotifier::send($beo->event->creator, 'BEO Change', "{$readiness->department} marked status as '{$validated['status']}' for BEO {$beo->beo_number}.", $beo->id);
        }

        return back()->with('success', 'Readiness status updated.');
    }

    // Screen 8: Department Readiness Dashboard (Sales view, per event/BEO)
    // Receives selected BEO via query string: ?beo=<id>
    public function dashboard(Request $request)
    {
        $beos = Beo::with('event')->orderByDesc('created_at')->get();

        $selectedBeo = null;
        if ($request->filled('beo')) {
            $selectedBeo = Beo::find($request->beo);
        }
        if (!$selectedBeo) {
            $selectedBeo = $beos->first();
        }

        $readinessList = collect();
        $overall = ['ready' => 0, 'total' => 0];

        if ($selectedBeo) {
            $selectedBeo->load('event.client', 'readiness.acknowledger');
            $readinessList = $selectedBeo->readiness;
            $overall['total'] = $readinessList->count();
            $overall['ready'] = $readinessList->whereIn('status', ['Ready', 'Confirmed'])->count();
        }

        return view('readiness.dashboard', compact('beos', 'selectedBeo', 'readinessList', 'overall'));
    }

    private function authorizeDepartment(DepartmentReadiness $readiness): void
    {
        if (auth()->user()->department !== $readiness->department) {
            abort(403, 'You can only update readiness for your own department.');
        }
    }
}
