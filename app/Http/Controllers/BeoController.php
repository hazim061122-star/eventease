<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Beo;
use App\Models\DepartmentReadiness;
use App\Models\Event;
use App\Models\Notification;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\SystemNotifier;

class BeoController extends Controller
{
    private array $departments = ['Housekeeping', 'F&B', 'Banquet', 'Engineering', 'Security', 'IT', 'Front Office'];

    public function index(Request $request)
    {
        $query = Beo::with('event');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('beo_number', 'like', "%{$s}%")
                  ->orWhereHas('event', fn($eventQuery) => $eventQuery->where('event_name', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('status')) {
            if ($request->status === 'distributed') {
                $query->whereNotNull('distributed_date');
            } else {
                $query->whereNull('distributed_date');
            }
        }

        $beos = $query->orderByDesc('created_at')->paginate(15);
        return view('beo.index', compact('beos'));
    }

    // Generate BEO page — pre-filled from event
    public function create(Event $event)
    {
        return view('beo.create', [
            'event'       => $event->load('client'),
            'departments' => $this->departments,
        ]);
    }

    // FR02: Generate BEO with optional attachments and special notes
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'special_notes'  => 'nullable|string|max:1000',
            'attachments.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', // 5MB each
        ]);

        $beoNumber = Beo::generateBeoNumber();

        // Handle file uploads
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('beo-attachments', 'public');
                $attachmentPaths[] = [
                    'path'         => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime'         => $file->getMimeType(),
                ];
            }
        }

        $beo = Beo::create([
            'event_id'      => $event->id,
            'beo_number'    => $beoNumber,
            'special_notes' => $request->special_notes,
            'attachments'   => count($attachmentPaths) ? $attachmentPaths : null,
            'generated_date' => now(),
        ]);

        // Generate PDF
        $pdf = Pdf::loadView('pdf.beo', ['event' => $event->load('client'), 'beo' => $beo]);
        $relativePath = 'beo/' . $beoNumber . '.pdf';
        Storage::disk('public')->put($relativePath, $pdf->output());
        $beo->update(['pdf_path' => $relativePath]);

        AuditLog::record('CREATE', 'beos', $beo->id, null, $beo->toArray());

        return redirect()->route('beo.distribute', $beo)->with('success', 'BEO generated successfully.');
    }

    // Show distribute page
    public function showDistribute(Beo $beo)
    {
        $beo->load('event');
        return view('beo.distribute', ['beo' => $beo, 'departments' => $this->departments]);
    }

    // FR03: Distribute BEO to departments with timestamp
    public function distribute(Request $request, Beo $beo)
    {
        $validated = $request->validate([
            'departments'   => 'required|array|min:1',
            'departments.*' => 'string',
        ]);

        $beo->update([
            'distributed_date'        => now(),
            'distributed_by'          => auth()->id(),
            'distributed_departments' => $validated['departments'],
        ]);

        foreach ($validated['departments'] as $dept) {
            DepartmentReadiness::firstOrCreate(
                ['beo_id' => $beo->id, 'department' => $dept],
                ['status' => 'Pending']
            );
        }

        // Notify operations staff in selected departments
        $usersToNotify = User::where('role', 'Operations')
            ->whereIn('department', $validated['departments'])
            ->get();

        foreach ($usersToNotify as $user) {
            SystemNotifier::send($user, 'New BEO', "BEO {$beo->beo_number} for '{$beo->event->event_name}' has been assigned to your department.", $beo->id);
        }

        AuditLog::record('UPDATE', 'beos', $beo->id, null, ['distributed_departments' => $validated['departments']]);

        return redirect()->route('beo.show', $beo)->with('success', 'BEO distributed to selected departments.');
    }

    public function show(Beo $beo)
    {
        $this->authorizeOperationsAccess($beo);
        $beo->load('event.client', 'event.payments', 'readiness', 'distributor');
        return view('beo.show', compact('beo'));
    }

    public function downloadPdf(Beo $beo)
    {
        $this->authorizeOperationsAccess($beo);
        if (!$beo->pdf_path || !Storage::disk('public')->exists($beo->pdf_path)) {
            abort(404, 'PDF not found. Please regenerate the BEO.');
        }
        return Storage::disk('public')->download($beo->pdf_path, $beo->beo_number . '.pdf');
    }

    // Download/view an individual attachment
    public function downloadAttachment(Beo $beo, int $index)
    {
        $this->authorizeOperationsAccess($beo);
        $attachments = $beo->attachments ?? [];
        if (!isset($attachments[$index])) {
            abort(404, 'Attachment not found.');
        }
        $att = $attachments[$index];
        if (!Storage::disk('public')->exists($att['path'])) {
            abort(404, 'File not found on disk.');
        }
        return Storage::disk('public')->download($att['path'], $att['original_name']);
    }

    private function authorizeOperationsAccess(Beo $beo): void
    {
        $user = auth()->user();

        if ($user->role === 'Operations' && !$beo->readiness()->where('department', $user->department)->exists()) {
            abort(403, 'This BEO is not assigned to your department.');
        }
    }
}
