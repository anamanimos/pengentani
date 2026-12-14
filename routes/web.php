<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// INVESTOR ROUTES (Root Level)
Route::get('/', [\App\Http\Controllers\InvestorDashboardController::class, 'home'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', [\App\Http\Controllers\InvestorDashboardController::class, 'home'])->middleware(['auth', 'verified']);
Route::get('/portofolio', [\App\Http\Controllers\InvestorDashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('investor.portfolio');
Route::get('/investor/pertanian/{uuid}', [\App\Http\Controllers\InvestorDashboardController::class, 'show'])->middleware(['auth', 'verified'])->name('investor.pertanian.show');
Route::get('/investor/pertanian/{uuid}/laporan', [\App\Http\Controllers\InvestorDashboardController::class, 'laporan'])->middleware(['auth', 'verified'])->name('investor.pertanian.laporan');
Route::get('/peluang', [\App\Http\Controllers\InvestorDashboardController::class, 'opportunities'])->middleware(['auth', 'verified'])->name('investor.opportunities');
Route::get('/penarikan', [\App\Http\Controllers\InvestorDashboardController::class, 'withdrawalHistory'])->middleware(['auth', 'verified'])->name('investor.withdrawals');
Route::get('/project/{uuid}', [\App\Http\Controllers\InvestorDashboardController::class, 'projectDetail'])->middleware(['auth', 'verified'])->name('investor.project.detail');
Route::get('/profile', [\App\Http\Controllers\InvestorDashboardController::class, 'profile'])->middleware(['auth', 'verified'])->name('investor.profile');
Route::get('/profile/edit', [\App\Http\Controllers\InvestorDashboardController::class, 'editProfile'])->middleware(['auth', 'verified'])->name('investor.profile.edit');
Route::patch('/profile', [\App\Http\Controllers\InvestorDashboardController::class, 'updateProfile'])->middleware(['auth', 'verified'])->name('investor.profile.update');

// AUTO-LOGIN ROUTES
Route::get('/autologin/{user}', [\App\Http\Controllers\AutoLoginController::class, 'handle'])->name('autologin')->middleware('signed');
Route::post('/autologin/{user}/force', [\App\Http\Controllers\AutoLoginController::class, 'forceLogin'])->name('autologin.force')->middleware('signed');

// WHATSAPP LOGIN & WEBHOOK
Route::post('/whatsapp/webhook', [\App\Http\Controllers\WhatsappLoginController::class, 'handleWebhook']);
Route::get('/login/whatsapp/{user}', [\App\Http\Controllers\WhatsappLoginController::class, 'autoLogin'])->name('whatsapp.login')->middleware('signed');
Route::get('/whatsapp/debug-log', function () {
    $waLog = file_exists(storage_path('logs/wa.txt'))
        ? implode("", array_slice(file(storage_path('logs/wa.txt')), -30))
        : 'wa.txt not found';
    $laravelLog = file_exists(storage_path('logs/laravel.log'))
        ? implode("", array_slice(file(storage_path('logs/laravel.log')), -80))
        : 'laravel.log not found';
    return response("=== WA.TXT (last 30) ===\n{$waLog}\n\n=== LARAVEL.LOG (last 80) ===\n{$laravelLog}", 200, ['Content-Type' => 'text/plain']);
});

// ADMIN / CONSOLE ROUTES
Route::prefix('console')->middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\ConsoleDashboardController::class, 'index'])->name('console.dashboard');

    // Combined Report (Excel & PDF View)
    Route::get('/report', [\App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
    Route::match(['get', 'post'], '/report/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('report.export');
    Route::match(['get', 'post'], '/report/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportPdf'])->name('report.export-pdf');

    // SETTINGS ROUTES
    Route::redirect('/settings', '/console/settings/general')->name('settings.index');
    Route::get('/settings/general', [\App\Http\Controllers\GeneralSettingController::class, 'index'])->name('settings.general.index');
    Route::post('/settings/general', [\App\Http\Controllers\GeneralSettingController::class, 'update'])->name('settings.general.update');
    Route::post('/settings/general/test-gemini', [\App\Http\Controllers\GeneralSettingController::class, 'testGemini'])->name('settings.general.test-gemini');
    Route::post('/settings/general/gemini-models', [\App\Http\Controllers\GeneralSettingController::class, 'getGeminiModels'])->name('settings.general.gemini-models');

    Route::redirect('/whatsapp', '/console/settings/whatsapp');
    Route::get('/settings/whatsapp', [\App\Http\Controllers\WhatsappSettingController::class, 'index'])->name('whatsapp.index');
    Route::post('/settings/whatsapp', [\App\Http\Controllers\WhatsappSettingController::class, 'saveSettings'])->name('whatsapp.settings.save');
    Route::post('/whatsapp/settings', [\App\Http\Controllers\WhatsappSettingController::class, 'saveSettings']);
    Route::get('/settings/storage', [\App\Http\Controllers\StorageSettingController::class, 'index'])->name('settings.storage.index');
    Route::post('/settings/storage', [\App\Http\Controllers\StorageSettingController::class, 'update'])->name('settings.storage.update');
    Route::post('/settings/storage/test', [\App\Http\Controllers\StorageSettingController::class, 'testConnection'])->name('settings.storage.test');
    Route::post('/settings/storage/migrate', [\App\Http\Controllers\StorageSettingController::class, 'migrateLocalToR2'])->name('settings.storage.migrate');
    Route::post('/settings/storage/delete-migrated', [\App\Http\Controllers\StorageSettingController::class, 'deleteMigratedLocalFiles'])->name('settings.storage.delete-migrated');

    Route::get('/settings/backup', [\App\Http\Controllers\BackupSettingController::class, 'index'])->name('settings.backup.index');
    Route::post('/settings/backup/save-settings', [\App\Http\Controllers\BackupSettingController::class, 'saveSettings'])->name('settings.backup.save-settings');
    Route::post('/settings/backup/create', [\App\Http\Controllers\BackupSettingController::class, 'create'])->name('settings.backup.create');
    Route::get('/settings/backup/download/{filename}', [\App\Http\Controllers\BackupSettingController::class, 'download'])->name('settings.backup.download');
    Route::post('/settings/backup/send-telegram/{filename}', [\App\Http\Controllers\BackupSettingController::class, 'sendTelegram'])->name('settings.backup.send-telegram');
    Route::delete('/settings/backup/delete/{filename}', [\App\Http\Controllers\BackupSettingController::class, 'delete'])->name('settings.backup.delete');
    Route::post('/settings/backup/test-telegram', [\App\Http\Controllers\BackupSettingController::class, 'testTelegram'])->name('settings.backup.test-telegram');

    // System Update & Migration Routes
    Route::get('/settings/system', [\App\Http\Controllers\SystemUpdateController::class, 'index'])->name('settings.system.index');
    Route::post('/settings/system/pull', [\App\Http\Controllers\SystemUpdateController::class, 'pull'])->name('settings.system.pull');
    Route::post('/settings/system/migrate', [\App\Http\Controllers\SystemUpdateController::class, 'migrate'])->name('settings.system.migrate');
    Route::post('/settings/system/migrate-status', [\App\Http\Controllers\SystemUpdateController::class, 'migrateStatus'])->name('settings.system.migrate-status');
    Route::post('/settings/system/clear-cache', [\App\Http\Controllers\SystemUpdateController::class, 'clearCache'])->name('settings.system.clear-cache');
    Route::post('/settings/system/git-status', [\App\Http\Controllers\SystemUpdateController::class, 'gitStatus'])->name('settings.system.git-status');
    Route::post('/settings/system/check-remote', [\App\Http\Controllers\SystemUpdateController::class, 'checkRemote'])->name('settings.system.check-remote');

    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('incomes')->group(function () {
        Route::resource('tengkulaks', \App\Http\Controllers\TengkulakController::class)->except(['create', 'show', 'edit']);
    });
    
    // Withdrawals
    Route::post('pertanians/{pertanian}/withdrawals', [\App\Http\Controllers\WithdrawalController::class, 'store'])->name('withdrawals.store');
    Route::put('withdrawals/{withdrawal}', [\App\Http\Controllers\WithdrawalController::class, 'update'])->name('withdrawals.update');
    Route::delete('withdrawals/{withdrawal}', [\App\Http\Controllers\WithdrawalController::class, 'destroy'])->name('withdrawals.destroy');
    
    Route::resource('kebuns', \App\Http\Controllers\KebunController::class);
    
    // Auto Login Generation (Admin side) -> Actually we don't need a specific route for generation, just the endpoint
    
    // Entity Management
    Route::resource('entities', \App\Http\Controllers\EntityController::class);
    Route::post('entities/{entity}/members', [\App\Http\Controllers\EntityController::class, 'addMember'])->name('entities.members.add');
    Route::delete('entities/{entity}/members/{user}', [\App\Http\Controllers\EntityController::class, 'removeMember'])->name('entities.members.remove');

    // User Management
    Route::post('users/stop-impersonate', [\App\Http\Controllers\UserController::class, 'stopImpersonate'])->name('users.stop_impersonate');
    Route::post('/users/{user}/impersonate', [\App\Http\Controllers\UserController::class, 'impersonate'])->name('users.impersonate');
    Route::patch('/users/{user}/toggle-active', [\App\Http\Controllers\UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('/users/{user}/send-invitation', [\App\Http\Controllers\UserController::class, 'sendInvitation'])->name('users.send-invitation');
    Route::resource('users', \App\Http\Controllers\UserController::class);
    
    // Master Tanaman
    Route::resource('tanamans', \App\Http\Controllers\TanamanController::class);
    Route::post('tanamans/ajax', [\App\Http\Controllers\TanamanController::class, 'storeAjax'])->name('tanamans.ajax');

    // Pertanian (Farm Plan)
    Route::resource('pertanians', \App\Http\Controllers\PertanianController::class);

    // Pencatatan Pembelian (Purchases)
    Route::resource('purchases/categories', \App\Http\Controllers\PurchaseCategoryController::class)
        ->names('purchase-categories')
        ->parameters(['categories' => 'purchase_category']);
    Route::get('purchases/ajax-dropdowns', [\App\Http\Controllers\PurchaseController::class, 'getDropdownsAjax'])->name('purchases.ajax-dropdowns');
    Route::post('purchases/ajax-store', [\App\Http\Controllers\PurchaseController::class, 'storeStoreAjax'])->name('purchases.ajax-store');
    Route::post('purchases/ajax-category', [\App\Http\Controllers\PurchaseController::class, 'storeCategoryAjax'])->name('purchases.ajax-category');
    Route::get('purchases/export', [\App\Http\Controllers\PurchaseController::class, 'export'])->name('purchases.export');
    Route::resource('purchases', \App\Http\Controllers\PurchaseController::class)->except(['create', 'show', 'edit', 'update']);
    Route::resource('purchases/vendor', \App\Http\Controllers\StoreController::class)
        ->names('stores')
        ->parameters(['vendor' => 'store']);
        
    // Pencatatan Pekerja
    Route::get('worker-jobs/ajax-dropdowns', [\App\Http\Controllers\WorkerJobController::class, 'getDropdownsAjax'])->name('worker-jobs.ajax-dropdowns');
    Route::post('worker-jobs/ajax-worker', [\App\Http\Controllers\WorkerJobController::class, 'storeWorkerAjax'])->name('worker-jobs.ajax-worker');
    Route::post('worker-jobs/ajax-category', [\App\Http\Controllers\WorkerJobController::class, 'storeCategoryAjax'])->name('worker-jobs.ajax-category');
    Route::get('worker-jobs/export', [\App\Http\Controllers\WorkerJobController::class, 'export'])->name('worker-jobs.export');
    Route::get('worker-jobs/check-duplicates', [\App\Http\Controllers\WorkerJobController::class, 'checkDuplicatesAjax'])->name('worker-jobs.check-duplicates');
    Route::post('worker-jobs/clean-duplicates', [\App\Http\Controllers\WorkerJobController::class, 'cleanDuplicatesAjax'])->name('worker-jobs.clean-duplicates');

    // Import Pekerja dari Foto / JSON AI
    Route::get('worker-jobs/import', [\App\Http\Controllers\JobImportController::class, 'index'])->name('worker-jobs.import.index');
    Route::get('worker-jobs/import/create', [\App\Http\Controllers\JobImportController::class, 'create'])->name('worker-jobs.import.create');
    Route::post('worker-jobs/import/photo', [\App\Http\Controllers\JobImportController::class, 'processPhoto'])->name('worker-jobs.import.process-photo');
    Route::post('worker-jobs/import/json', [\App\Http\Controllers\JobImportController::class, 'processJson'])->name('worker-jobs.import.process-json');
    Route::get('worker-jobs/import/{importLog}/review', [\App\Http\Controllers\JobImportController::class, 'review'])->name('worker-jobs.import.review');
    Route::post('worker-jobs/import/{importLog}/rows/{row}', [\App\Http\Controllers\JobImportController::class, 'updateRow'])->name('worker-jobs.import.update-row');
    Route::delete('worker-jobs/import/{importLog}/rows/{row}', [\App\Http\Controllers\JobImportController::class, 'deleteRow'])->name('worker-jobs.import.delete-row');
    Route::post('worker-jobs/import/{importLog}/bulk-status', [\App\Http\Controllers\JobImportController::class, 'bulkStatus'])->name('worker-jobs.import.bulk-status');
    Route::post('worker-jobs/import/{importLog}/commit', [\App\Http\Controllers\JobImportController::class, 'commit'])->name('worker-jobs.import.commit');
    Route::delete('worker-jobs/import/{importLog}', [\App\Http\Controllers\JobImportController::class, 'destroy'])->name('worker-jobs.import.destroy');
    Route::post('worker-jobs/import/save-mapping', [\App\Http\Controllers\JobImportController::class, 'saveMappingAjax'])->name('worker-jobs.import.save-mapping');
    Route::get('worker-jobs/import/mappings', [\App\Http\Controllers\JobImportController::class, 'getMappingsAjax'])->name('worker-jobs.import.get-mappings');
    Route::delete('worker-jobs/import/mappings/{id}', [\App\Http\Controllers\JobImportController::class, 'deleteMappingAjax'])->name('worker-jobs.import.delete-mapping');

    Route::resource('worker-jobs/categories', \App\Http\Controllers\JobCategoryController::class)->names('job-categories')->parameters(['categories' => 'job_category']);
    Route::resource('worker-jobs', \App\Http\Controllers\WorkerJobController::class)->except(['create', 'show', 'edit', 'update']);

    // Pencatatan Pendapatan (Incomes)
    Route::post('incomes/ajax-category', [\App\Http\Controllers\IncomeController::class, 'storeCategoryAjax'])->name('incomes.ajax-category');
    Route::resource('incomes/categories', \App\Http\Controllers\IncomeCategoryController::class)->names('income-categories');
    Route::get('incomes/export', [\App\Http\Controllers\IncomeController::class, 'export'])->name('incomes.export');
    Route::resource('incomes', \App\Http\Controllers\IncomeController::class)->except(['create', 'show', 'edit', 'update']);

    // Pertanian Investors
    Route::get('pertanians/{pertanian}/investors', [\App\Http\Controllers\PertanianInvestorController::class, 'index'])->name('pertanians.investors.index');
    Route::get('pertanians/{pertanian}/investors/create', [\App\Http\Controllers\PertanianInvestorController::class, 'create'])->name('pertanians.investors.create');
    Route::post('pertanians/{pertanian}/investors', [\App\Http\Controllers\PertanianInvestorController::class, 'store'])->name('pertanians.investors.store');
    Route::get('pertanians/{pertanian}/investors/{investor}/edit', [\App\Http\Controllers\PertanianInvestorController::class, 'edit'])->name('pertanians.investors.edit');
    Route::put('pertanians/{pertanian}/investors/{investor}', [\App\Http\Controllers\PertanianInvestorController::class, 'update'])->name('pertanians.investors.update');
    Route::delete('pertanians/{pertanian}/investors/{investor}', [\App\Http\Controllers\PertanianInvestorController::class, 'destroy'])->name('pertanians.investors.destroy');

    // Pertanian Updates (Informasi)
    Route::get('updates', [\App\Http\Controllers\PertanianUpdateController::class, 'globalIndex'])->name('updates.global_index');
    Route::get('updates/create', [\App\Http\Controllers\PertanianUpdateController::class, 'globalCreate'])->name('updates.global_create');
    Route::post('updates', [\App\Http\Controllers\PertanianUpdateController::class, 'globalStore'])->name('updates.global_store');
    Route::resource('pertanians.updates', \App\Http\Controllers\PertanianUpdateController::class)->except(['show']);

    // Bukti Transaksi
    Route::get('transaction-proofs/{transaction_proof}/proxy-image', [\App\Http\Controllers\TransactionProofController::class, 'proxyImage'])->name('transaction-proofs.proxy-image');
    Route::patch('transaction-proofs/{transaction_proof}/rename', [\App\Http\Controllers\TransactionProofController::class, 'rename'])->name('transaction-proofs.rename');
    Route::get('transaction-proofs/{transaction_proof}/edit', [\App\Http\Controllers\TransactionProofController::class, 'edit'])->name('transaction-proofs.edit');
    Route::post('transaction-proofs/{transaction_proof}/edit-image', [\App\Http\Controllers\TransactionProofController::class, 'saveEditedImage'])->name('transaction-proofs.edit-image');
    Route::get('transaction-proofs/{transaction_proof}/history', [\App\Http\Controllers\TransactionProofController::class, 'history'])->name('transaction-proofs.history');
    Route::post('transaction-proofs/{transaction_proof}/revert-image', [\App\Http\Controllers\TransactionProofController::class, 'revertImage'])->name('transaction-proofs.revert-image');
    Route::resource('transaction-proofs', \App\Http\Controllers\TransactionProofController::class)->only(['index', 'store', 'show', 'destroy']);
});

require __DIR__.'/auth.php';

// GIT PULL ROUTE (Super Admin Only)
Route::match(['get', 'post'], '/pull', [\App\Http\Controllers\GitPullController::class, 'handle'])
    ->middleware('auth')
    ->name('git.pull');

Route::get('/logs', function() {
    $path = storage_path('logs/laravel.log');
    if (!\Illuminate\Support\Facades\File::exists($path)) return 'No logs';
    
    $lines = file($path);
    return response(implode("", array_slice($lines, -500)))->header('Content-Type', 'text/plain');
});
