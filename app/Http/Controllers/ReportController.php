<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Display a listing of the reports.
     */
    public function index(Request $request)
    {
        $query = Report::with(['category', 'user'])->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location_address', 'like', "%{$search}%");
            });
        }

        // If user is a citizen, they only see their own reports
        if (auth()->user()->role->name === 'citizen') {
            $query->where('user_id', auth()->id());
        }

        $reports = $query->paginate(10);

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new report.
     */
    public function create()
    {
        $categories = Category::all();
        return view('reports.create', compact('categories'));
    }

    /**
     * Store a newly created report in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location_address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'severity' => 'required|in:low,medium,high,critical',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('reports', 'public');
                $imagePaths[] = Storage::url($path);
            }
        }

        $report = Report::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location_address' => $validated['location_address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'severity' => $validated['severity'],
            'status' => 'pending',
            'images' => $imagePaths,
        ]);

        if (auth()->check()) {
            return redirect()->route('reports.show', $report)->with('success', 'Report submitted successfully!');
        }

        return redirect()->route('reports.public')->with('success', 'Report submitted successfully! It will be reviewed by our team.');
    }

    /**
     * Display the specified report.
     */
    public function show(Report $report)
    {
        // Authorization: Citizen only sees their own
        if (auth()->user()->role->name === 'citizen' && $report->user_id !== auth()->id()) {
            abort(403);
        }

        $report->load(['category', 'user', 'updates.user']);

        $staffMembers = [];
        if (auth()->user()->role->name === 'admin') {
            $staffMembers = \App\Models\User::where('role_id', 2)->get();
        }

        return view('reports.show', compact('report', 'staffMembers'));
    }

    /**
     * Display a listing of reports for the public view.
     */
    public function publicIndex(Request $request)
    {
        $search = $request->input('search');

        $query = Report::with(['category', 'user'])
            ->where('is_published', true) // Only show moderated reports
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location_address', 'like', "%{$search}%");
                });
            });

        $recentRoads = (clone $query)->orderBy('created_at', 'desc')->take(6)->get();
        $finishedRoads = (clone $query)->where('status', 'resolved')->orderBy('resolved_at', 'desc')->take(6)->get();
        $inProgressRoads = (clone $query)->where('status', 'in_progress')->orderBy('updated_at', 'desc')->take(6)->get();

        return view('road-updates', compact('recentRoads', 'finishedRoads', 'inProgressRoads', 'search'));
    }

    /**
     * Publish/Moderation Toggle
     */
    public function togglePublish(Report $report)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $report->update(['is_published' => !$report->is_published]);

        $status = $report->is_published ? 'published' : 'hidden';
        return back()->with('success', "Report is now {$status}.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $report->delete();

        return redirect()->route('dashboard')->with('success', 'Report deleted successfully.');
    }
    public function details(Report $report)
    {
        $report->load(['category', 'user', 'updates.user']);
        return view('reports.partials.details', compact('report'));
    }
}
