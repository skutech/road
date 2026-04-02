<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportUpdate;
use Illuminate\Http\Request;

class ReportUpdateController extends Controller
{
    /**
     * Store a newly created report update in storage.
     */
    public function store(Request $request, Report $report)
    {
        // Authorization: Only Staff and Admin can update status
        if (!in_array(auth()->user()->role->name, ['admin', 'staff'])) {
            abort(403, 'Only authorized staff can update report status.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,rejected',
            'comment' => 'required|string|min:5',
        ]);

        $oldStatus = $report->status;
        $newStatus = $validated['status'];

        // Create the update log
        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'comment' => $validated['comment'],
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        // Update the main report
        $report->status = $newStatus;

        // If resolved, mark the timestamp
        if ($newStatus === 'resolved' && !$report->resolved_at) {
            $report->resolved_at = now();
        } elseif ($newStatus !== 'resolved') {
            $report->resolved_at = null;
        }

        $report->save();

        return redirect()->route('reports.show', $report)->with('success', 'Status updated successfully!');
    }
}
