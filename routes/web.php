<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $stats = [
        'total' => \App\Models\Report::count(),
        'resolved' => \App\Models\Report::where('status', 'resolved')->count(),
        'pending' => \App\Models\Report::where('status', 'pending')->count(),
    ];

    $recentResolved = \App\Models\Report::with(['category', 'user'])
        ->where('status', 'resolved')
        ->latest('resolved_at')
        ->take(3)
        ->get();

    return view('welcome', compact('stats', 'recentResolved'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Public Report Routes
Route::get('/reports/create', [\App\Http\Controllers\ReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}/details', [\App\Http\Controllers\ReportController::class, 'details'])->name('reports.details');

Route::get('/road-updates', [\App\Http\Controllers\ReportController::class, 'publicIndex'])->name('reports.public');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $data = [];

    if ($user->role->name === 'citizen') {
        $data['my_reports'] = \App\Models\Report::where('user_id', $user->id)->latest()->take(5)->get();
        $data['total_reports'] = \App\Models\Report::where('user_id', $user->id)->count();
        $data['resolved_reports'] = \App\Models\Report::where('user_id', $user->id)->where('status', 'resolved')->count();
    } else {
        // Staff/Admin view
        $data['pending_reports'] = \App\Models\Report::where('status', 'pending')->count();
        $data['recent_reports'] = \App\Models\Report::with(['category', 'user'])->latest()->take(10)->get();
        $data['urgent_count'] = \App\Models\Report::whereIn('severity', ['high', 'critical'])->where('status', '!=', 'resolved')->count();

        if ($user->role->name === 'admin') {
            $data['staff_members'] = \App\Models\User::where('role_id', 2)->get();
        }

        if ($user->role->name === 'staff') {
            $data['assigned_reports'] = \App\Models\Report::where('assigned_to', $user->id)->where('status', '!=', 'resolved')->get();
        }
    }

    return view('dashboard', $data);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/reports/{report}/assign', function (\Illuminate\Http\Request $request, \App\Models\Report $report) {
        if (auth()->user()->role->name !== 'admin')
            abort(403);

        $request->validate(['staff_id' => 'required|exists:users,id']);
        $report->update(['assigned_to' => $request->staff_id]);

        return back()->with('success', 'Report assigned successfully!');
    })->name('reports.assign');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Report Routes (Protected: Index/List for Users, Updates, Moderation)
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');

    // Moderation & Management
    Route::post('/reports/{report}/toggle-publish', [\App\Http\Controllers\ReportController::class, 'togglePublish'])->name('reports.toggle-publish');
    Route::delete('/reports/{report}', [\App\Http\Controllers\ReportController::class, 'destroy'])->name('reports.destroy');

    Route::get('/users', function (\Illuminate\Http\Request $request) {
        if (auth()->user()->role->name !== 'admin')
            abort(403);

        $search = $request->query('search');
        $users = \App\Models\User::with('role')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.users', compact('users', 'search'));
    })->name('admin.users');

    // Admin Staff Management
    Route::get('/admin/staff/create', [\App\Http\Controllers\AdminStaffController::class, 'create'])->name('admin.staff.create');
    Route::post('/admin/staff', [\App\Http\Controllers\AdminStaffController::class, 'store'])->name('admin.staff.store');

    Route::post('/reports/{report}/updates', [\App\Http\Controllers\ReportUpdateController::class, 'store'])->name('reports.updates.store');
});



require __DIR__ . '/auth.php';
