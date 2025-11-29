<?php

namespace App\Http\Controllers;

use App\Models\Approver;
use Illuminate\Http\Request;

class ApproverController extends Controller
{
    /**
     * Display a listing of approvers.
     */
    public function index()
    {
        $approvers = Approver::paginate(10);
        return view('approvers.index', compact('approvers'));
    }

    /**
     * Show the form for creating a new approver.
     */
    public function create()
    {
        return view('approvers.create');
    }

    /**
     * Store a newly created approver in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'email' => 'required|email|unique:approvers',
        ]);

        Approver::create($validated);

        return redirect()->route('approvers.index')
                       ->with('success', 'Approver created successfully!');
    }

    /**
     * Display the specified approver.
     */
    public function show(Approver $approver)
    {
        return view('approvers.show', compact('approver'));
    }

    /**
     * Show the form for editing the specified approver.
     */
    public function edit(Approver $approver)
    {
        return view('approvers.edit', compact('approver'));
    }

    /**
     * Update the specified approver in storage.
     */
    public function update(Request $request, Approver $approver)
    {
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'email' => 'required|email|unique:approvers,email,' . $approver->getKey() . ',approver_ID',
        ]);

        $approver->update($validated);

        return redirect()->route('approvers.index')
                       ->with('success', 'Approver updated successfully!');
    }

    /**
     * Remove the specified approver from storage.
     */
    public function destroy(Approver $approver)
    {
        $approver->delete();

        return redirect()->route('approvers.index')
                       ->with('success', 'Approver deleted successfully!');
    }
}
