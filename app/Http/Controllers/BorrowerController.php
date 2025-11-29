<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    /**
     * Display a listing of borrowers.
     */
    public function index()
    {
        $borrowers = Borrower::paginate(10);
        return view('borrowers.index', compact('borrowers'));
    }

    /**
     * Show the form for creating a new borrower.
     */
    public function create()
    {
        return view('borrowers.create');
    }

    /**
     * Store a newly created borrower in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_no' => 'required|string|max:20',
            'email' => 'required|email|unique:borrowers',
            'address' => 'required|string|max:500',
            'role' => 'required|in:student,faculty,staff',
        ]);

        Borrower::create($validated);

        return redirect()->route('borrowers.index')
                       ->with('success', 'Borrower created successfully!');
    }

    /**
     * Display the specified borrower.
     */
    public function show(Borrower $borrower)
    {
        return view('borrowers.show', compact('borrower'));
    }

    /**
     * Show the form for editing the specified borrower.
     */
    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    /**
     * Update the specified borrower in storage.
     */
    public function update(Request $request, Borrower $borrower)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_no' => 'required|string|max:20',
            'email' => 'required|email|unique:borrowers,email,' . $borrower->getKey() . ',borrower_ID',
            'address' => 'required|string|max:500',
            'role' => 'required|in:student,faculty,staff',
        ]);

        $borrower->update($validated);

        return redirect()->route('borrowers.index')
                       ->with('success', 'Borrower updated successfully!');
    }

    /**
     * Remove the specified borrower from storage.
     */
    public function destroy(Borrower $borrower)
    {
        $borrower->delete();

        return redirect()->route('borrowers.index')
                       ->with('success', 'Borrower deleted successfully!');
    }
}
