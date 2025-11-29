<?php

namespace App\Http\Controllers;

use App\Models\SystemAdministrator;
use Illuminate\Http\Request;

class SystemAdministratorController extends Controller
{
    /**
     * Display a listing of system administrators.
     */
    public function index()
    {
        $administrators = SystemAdministrator::with('equipmentRecord')->paginate(10);
        return view('system-administrators.index', compact('administrators'));
    }

    /**
     * Show the form for creating a new system administrator.
     */
    public function create()
    {
        return view('system-administrators.create');
    }

    /**
     * Store a newly created system administrator in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_ID' => 'required|exists:equipment_records,equipment_ID',
            'name' => 'required|string|max:255',
        ]);

        SystemAdministrator::create($validated);

        return redirect()->route('system-administrators.index')
                       ->with('success', 'System administrator created successfully!');
    }

    /**
     * Display the specified system administrator.
     */
    public function show(SystemAdministrator $administrator)
    {
        return view('system-administrators.show', compact('administrator'));
    }

    /**
     * Show the form for editing the specified system administrator.
     */
    public function edit(SystemAdministrator $administrator)
    {
        return view('system-administrators.edit', compact('administrator'));
    }

    /**
     * Update the specified system administrator in storage.
     */
    public function update(Request $request, SystemAdministrator $administrator)
    {
        $validated = $request->validate([
            'equipment_ID' => 'required|exists:equipment_records,equipment_ID',
            'name' => 'required|string|max:255',
        ]);

        $administrator->update($validated);

        return redirect()->route('system-administrators.index')
                       ->with('success', 'System administrator updated successfully!');
    }

    /**
     * Remove the specified system administrator from storage.
     */
    public function destroy(SystemAdministrator $administrator)
    {
        $administrator->delete();

        return redirect()->route('system-administrators.index')
                       ->with('success', 'System administrator deleted successfully!');
    }
}
