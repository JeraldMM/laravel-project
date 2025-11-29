<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\Penalty;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    /**
     * Display a listing of lending records.
     */
    public function index()
    {
        $records = Record::with('lendingRequest.borrower', 'lendingRequest.equipment')
                        ->paginate(10);
        return view('records.index', compact('records'));
    }

    /**
     * Display the specified record.
     */
    public function show(Record $record)
    {
        $record->load('lendingRequest', 'penalties');
        return view('records.show', compact('record'));
    }

    /**
     * Show the form for recording equipment return.
     */
    public function returnForm(Record $record)
    {
        if ($record->isReturned()) {
            return redirect()->route('records.show', $record)
                           ->with('error', 'Equipment has already been returned.');
        }
        return view('records.return-form', compact('record'));
    }

    /**
     * Record equipment return and calculate penalties.
     */
    public function recordReturn(Request $request, Record $record)
    {
        if ($record->isReturned()) {
            return redirect()->route('records.show', $record)
                           ->with('error', 'Equipment has already been returned.');
        }

        $validated = $request->validate([
            'condition_on_return' => 'required|in:good,damaged,lost',
        ]);

        // Record the return
        $record->recordReturn($validated['condition_on_return']);

        // Calculate penalties
        $penalty = $this->calculatePenalty($record, $validated['condition_on_return']);
        if ($penalty > 0) {
            Penalty::create([
                'lendingRecord_ID' => $record->getKey(),
                'penalty_type' => $record->daysOverdue() > 0 ? 'late_return' : 'damage',
                'amount' => $penalty,
                'notes' => $this->generatePenaltyNotes($record, $validated['condition_on_return']),
            ]);
        }

        return redirect()->route('records.show', $record)
                       ->with('success', 'Equipment return recorded successfully!');
    }

    /**
     * Calculate penalty amount based on overdue days and condition.
     */
    private function calculatePenalty(Record $record, string $condition): float
    {
        $penalty = 0;

        // Calculate late return penalty (e.g., $5 per day)
        if ($record->daysOverdue() > 0) {
            $penalty += $record->daysOverdue() * 5;
        }

        // Add damage penalty
        if ($condition === 'damaged') {
            $penalty += 25; // Fixed damage fee
        } elseif ($condition === 'lost') {
            $penalty += 100; // Fixed lost fee
        }

        return $penalty;
    }

    /**
     * Generate penalty notes.
     */
    private function generatePenaltyNotes(Record $record, string $condition): string
    {
        $notes = [];

        if ($record->daysOverdue() > 0) {
            $notes[] = "Late return: {$record->daysOverdue()} days overdue";
        }

        if ($condition === 'damaged') {
            $notes[] = "Equipment returned in damaged condition";
        } elseif ($condition === 'lost') {
            $notes[] = "Equipment reported as lost";
        }

        return implode('. ', $notes);
    }

    /**
     * Display overdue equipment.
     */
    public function overdue()
    {
        $overdueRecords = Record::whereNull('return_date')
                               ->where('due_date', '<', now()->toDateString())
                               ->with('lendingRequest.borrower', 'lendingRequest.equipment')
                               ->paginate(10);

        return view('records.overdue', compact('overdueRecords'));
    }
}
