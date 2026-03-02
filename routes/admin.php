Route::prefix('service-packs')->name('service-packs.')->group(function () {
    Route::get('/', [ServicePackController::class, 'index'])->name('index');
    Route::get('/{pack}/edit', [ServicePackController::class, 'edit'])->name('edit');
    Route::put('/{pack}', [ServicePackController::class, 'update'])->name('update');
}); 