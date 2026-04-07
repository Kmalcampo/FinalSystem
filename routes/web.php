<?php

use App\Http\Controllers\CaseAssignmentController;
use App\Http\Controllers\CaseNoteController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LegalCaseController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;
use App\Models\CaseAssignment;
use App\Models\CaseNote;
use App\Models\Document;
use App\Models\Hearing;
use App\Models\Invoice;
use App\Models\LegalCase;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $totalCases = LegalCase::visibleTo($user)->count();

    $rolePriority = ['admin', 'lawyer', 'paralegal', 'court-clerk', 'judge', 'client'];
    $primaryRole = $user->roles
        ->sortBy(function ($role) use ($rolePriority) {
            $position = array_search($role->slug, $rolePriority, true);

            return $position === false ? 999 : $position;
        })
        ->first();

    $primaryRoleSlug = $primaryRole?->slug ?? 'unassigned';
    $roleSummary = [
        'admin' => 'Manage system users, permissions, and monitor all legal operations.',
        'lawyer' => 'Handle assigned cases, hearings, legal documents, and billing progress.',
        'paralegal' => 'Support assigned cases with document prep, scheduling, and case updates.',
        'client' => 'Track your case progress, hearings, uploaded files, and invoices.',
        'judge' => 'Review case filings and monitor hearing schedules for decisions.',
        'court-clerk' => 'Coordinate hearing schedules and maintain court status updates.',
        'unassigned' => 'Your account does not have an assigned role yet. Please contact admin.',
    ];

    $dashboardStats = [
        'visible_cases' => $totalCases,
        'documents' => Document::whereHas('legalCase', function ($query) use ($user) {
            $query->visibleTo($user);
        })->count(),
        'upcoming_hearings' => Hearing::whereHas('legalCase', function ($query) use ($user) {
            $query->visibleTo($user);
        })->where('scheduled_date', '>=', now())->count(),
        'pending_invoices' => Invoice::whereHas('legalCase', function ($query) use ($user) {
            $query->visibleTo($user);
        })->where('status', 'pending')->count(),
        'my_assignments' => CaseAssignment::where('user_id', $user->id)->count(),
        'my_notes' => CaseNote::where('author_id', $user->id)->count(),
    ];

    return view('dashboard', [
        'primaryRoleSlug' => $primaryRoleSlug,
        'primaryRoleName' => $primaryRole?->name ?? 'Unassigned',
        'roleSummary' => $roleSummary[$primaryRoleSlug],
        'dashboardStats' => $dashboardStats,
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('legal-cases', LegalCaseController::class);
    Route::resource('documents', DocumentController::class);
    Route::resource('hearings', HearingController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('case-notes', CaseNoteController::class);
    Route::resource('case-assignments', CaseAssignmentController::class);
});

Route::middleware(['auth', 'role:Admin', 'permission:rbac.manage'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::get('user-roles', [UserRoleController::class, 'index'])->name('user-roles.index');
    Route::put('user-roles/{user}', [UserRoleController::class, 'update'])->name('user-roles.update');
});

require __DIR__.'/auth.php';
