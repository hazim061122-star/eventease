<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Event;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\SystemNotifier;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('event.client', 'event.payments');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('event', fn($eventQuery) => $eventQuery->where('event_name', 'like', "%{$s}%"))
                  ->orWhereHas('event.client', fn($clientQuery) => $clientQuery->where('client_name_hash', Client::lookupHash($s)));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->orderByDesc('created_at')->paginate(20);

        $allPayments = Payment::all();
        $totalPending  = $allPayments->where('status', 'Pending')->sum(fn ($payment) => (float) $payment->amount);
        $totalReceived = $allPayments->whereIn('status', ['Received', 'Verified'])->sum(fn ($payment) => (float) $payment->amount);
        $totalInvoiced = $allPayments->sum(fn ($payment) => (float) $payment->amount);

        return view('payments.index', compact('payments', 'totalPending', 'totalReceived', 'totalInvoiced'));
    }

    public function create(Event $event)
    {
        return view('payments.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'payment_type'     => 'required|in:Deposit,LO,LOU,Partial,Full',
            'amount'           => 'required|numeric|min:0.01',
            'reference_number' => 'nullable|string|max:50',
            'received_date'    => 'nullable|date',
            'due_date'         => 'nullable|date',
            'notes'            => 'nullable|string|max:255',
        ]);

        $payment = Payment::create([
            ...$validated,
            'event_id'  => $event->id,
            'status'    => $request->filled('received_date') ? 'Received' : 'Pending',
            'updated_by' => auth()->id(),
        ]);

        AuditLog::record('CREATE', 'payments', $payment->id, null, $payment->toArray());

        // Notify the sales coordinator who created the event
        if ($event->created_by) {
            SystemNotifier::send($event->creator, 'Payment Recorded', "Payment ({$payment->payment_type}) of RM " . number_format($payment->amount, 2) . " recorded for '{$event->event_name}'.");
        }

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate(['status' => 'required|in:Pending,Received,Verified']);

        $old = $payment->toArray();
        $payment->update([
            'status'        => $request->status,
            'received_date' => $request->status !== 'Pending' ? ($payment->received_date ?? now()->toDateString()) : null,
            'updated_by'    => auth()->id(),
        ]);

        AuditLog::record('UPDATE', 'payments', $payment->id, $old, $payment->toArray());

        return back()->with('success', 'Payment status updated.');
    }
}
