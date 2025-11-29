<?php

namespace App\Http\Controllers;

use App\Models\LendingRequest;
use Illuminate\Http\Request;

class LendingRequestController extends Controller
{
    /**
     * Display a listing of lending requests.
     */
    public function index()
    {
        $lendingRequests = LendingRequest::with('borrower', 'equipment', 'approver')->paginate(10);
        return view('lending-requests.index', compact('lendingRequests'));
    }

    /**
     * Show the form for creating a new lending request.
     */
    public function create()
    {
        return view('lending-requests.create');
    }

    /**
     * Store a newly created lending request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_ID' => 'required|exists:borrowers,borrower_ID',
            'equipment_ID' => 'required|exists:equipment_records,equipment_ID',
            'approver_ID' => 'required|exists:approvers,approver_ID',
            'request_date' => 'required|date',
            'purpose' => 'required|string|max:500',
            'return_date' => 'nullable|date|after:request_date',
            'status' => 'required|in:pending,approved,declined',
        ]);

        LendingRequest::create($validated);

        return redirect()->route('lending-requests.index')
                       ->with('success', 'Lending request created successfully!');
    }

    /**
     * Display the specified lending request.
     */
    public function show(LendingRequest $lendingRequest)
    {
        return view('lending-requests.show', compact('lendingRequest'));
    }

    /**
     * Show the form for editing the specified lending request.
     */
    public function edit(LendingRequest $lendingRequest)
    {
        return view('lending-requests.edit', compact('lendingRequest'));
    }

    /**
     * Update the specified lending request in storage.
     */
    public function update(Request $request, LendingRequest $lendingRequest)
    {
        // Only allow updates if request is pending
        if (!$lendingRequest->canUpdate()) {
            return redirect()->route('lending-requests.show', $lendingRequest)
                           ->with('error', 'Can only update pending requests.');
        }

        $validated = $request->validate([
            'equipment_ID' => 'required|exists:equipment_records,equipment_ID',
            'purpose' => 'required|string|max:500',
            'return_date' => 'nullable|date|after:request_date',
        ]);

        $lendingRequest->update($validated);

        return redirect()->route('lending-requests.show', $lendingRequest)
                       ->with('success', 'Lending request updated successfully!');
    }

    /**
     * Cancel a lending request (only if pending).
     */
    public function cancel(LendingRequest $lendingRequest)
    {
        if (!$lendingRequest->canCancel()) {
            return redirect()->route('lending-requests.show', $lendingRequest)
                           ->with('error', 'Can only cancel pending requests.');
        }

        $lendingRequest->update(['status' => 'declined']);

        return redirect()->route('lending-requests.index')
                       ->with('success', 'Request cancelled successfully!');
    }

    /**
     * Approve a lending request.
     */
    public function approve(LendingRequest $lendingRequest)
    {
        if (!$lendingRequest->approve()) {
            return redirect()->route('lending-requests.show', $lendingRequest)
                           ->with('error', 'Can only approve pending requests.');
        }

        return redirect()->route('lending-requests.show', $lendingRequest)
                       ->with('success', 'Request approved successfully!');
    }

    /**
     * Decline a lending request.
     */
    public function decline(LendingRequest $lendingRequest)
    {
        if (!$lendingRequest->decline()) {
            return redirect()->route('lending-requests.show', $lendingRequest)
                           ->with('error', 'Can only decline pending requests.');
        }

        return redirect()->route('lending-requests.show', $lendingRequest)
                       ->with('success', 'Request declined successfully!');
    }

    /**
     * Remove the specified lending request from storage.
     */
    public function destroy(LendingRequest $lendingRequest)
    {
        if ($lendingRequest->status !== 'pending') {
            return redirect()->route('lending-requests.index')
                           ->with('error', 'Can only delete pending requests.');
        }

        $lendingRequest->delete();

        return redirect()->route('lending-requests.index')
                       ->with('success', 'Lending request deleted successfully!');
    }
}
