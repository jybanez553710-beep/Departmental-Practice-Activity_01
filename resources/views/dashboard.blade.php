// Redirect the main page to the dashboard (or login if not authenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Route
    Route::get('/dashboard', function () {
        return redirect()->route('plants.index'); // Send them straight to the plant list
    })->name('dashboard');

    // Plant CRUD Routes
    Route::resource('plants', PlantController::class);

    // Plant Reports Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});