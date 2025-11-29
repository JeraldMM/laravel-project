<?php

namespace App\Http\Controllers;

use App\Models\EquipmentRecord;
use Illuminate\Http\Request;

class EquipmentRecordController extends Controller
{
    /**
     * Display a listing of equipment records.
     */
    public function index()
    {
        $equipments = EquipmentRecord::paginate(10);
        return view('equipment-records.index', compact('equipments'));
    }

    /**
     * Show the form for creating a new equipment record.
     */
    public function create()
    {
        return view('equipment-records.create');
    }

    /**
     * Store a newly created equipment record in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'calatergy' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'condition' => 'required|string|max:100',
            'status' => 'required|in:available,unavailable',
        ]);

        EquipmentRecord::create($validated);

        return redirect()->route('equipment-records.index')
                       ->with('success', 'Equipment record created successfully!');
    }

    /**
     * Display the specified equipment record.
     */
    public function show(EquipmentRecord $equipment)
    {
        return view('equipment-records.show', compact('equipment'));
    }

    /**
     * Show the form for editing the specified equipment record.
     */
    public function edit(EquipmentRecord $equipment)
    {
        return view('equipment-records.edit', compact('equipment'));
    }

    /**
     * Update the specified equipment record in storage.
     */
    public function update(Request $request, EquipmentRecord $equipment)
    {
        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'calatergy' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'condition' => 'required|string|max:100',
            'status' => 'required|in:available,unavailable',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment-records.index')
                       ->with('success', 'Equipment record updated successfully!');
    }

    /**
     * Remove the specified equipment record from storage.
     */
    public function destroy(EquipmentRecord $equipment)
    {
        if (!$equipment->canDelete()) {
            return redirect()->route('equipment-records.index')
                           ->with('error', 'Cannot delete equipment with active loans. Return all borrowed items first.');
        }

        $equipment->delete();

        return redirect()->route('equipment-records.index')
                       ->with('success', 'Equipment record deleted successfully!');
    }
}
