<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\EventChangeRequest;
use App\Models\User;
use App\Services\SystemNotifier;
use Illuminate\Http\Request;

class EventChangeRequestController extends Controller
{
    public function index()
    {
        $query = EventChangeRequest::with('event.client', 'requester', 'resolver')->latest();
        if (auth()->user()->isCustomer()) {
            $query->where('requested_by', auth()->id());
        }
        return view('change-requests.index', ['requests' => $query->paginate(20)]);
    }

    public function store(Request $request, Event $event)
    {
        abort_unless(auth()->user()->isCustomer() && $event->client?->user_id === auth()->id(), 403);
        $validated = $request->validate(['subject' => 'required|string|max:100', 'details' => 'required|string|max:2000']);
        $changeRequest = $event->changeRequests()->create([...$validated, 'requested_by' => auth()->id()]);
        AuditLog::record('CREATE', 'event_change_requests', $changeRequest->id, null, $changeRequest->toArray());

        User::whereIn('role', ['Sales', 'Admin'])->where('is_active', true)->each(fn ($user) =>
            SystemNotifier::send($user, 'Customer Change Request', "{$event->client->client_name} requested a change for '{$event->event_name}': {$validated['subject']}")
        );
        return back()->with('success', 'Your change request has been sent to the event team.');
    }

    public function update(Request $request, EventChangeRequest $changeRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Rejected,Completed',
            'staff_response' => 'required|string|max:2000',
        ]);
        $old = $changeRequest->toArray();
        $changeRequest->update([...$validated, 'resolved_by' => auth()->id(), 'resolved_at' => now()]);
        AuditLog::record('UPDATE', 'event_change_requests', $changeRequest->id, $old, $changeRequest->toArray());
        SystemNotifier::send($changeRequest->requester, 'Change Request Update', "Your request for '{$changeRequest->event->event_name}' is now {$validated['status']}. {$validated['staff_response']}");
        return back()->with('success', 'Change request updated.');
    }
}
