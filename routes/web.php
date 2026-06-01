<?php


use App\Http\Controllers\VerifyController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontController;



Route::get('/', [FrontController::class, 'index'])->name('home_page')->middleware('RemoveFbclid');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/addlink', [LinkController::class, 'linkPage'])->name('addlink.index');
    Route::post('/addlink', [LinkController::class, 'linkInsert'])->name('addlink.linkinsert');
    Route::get('/link/edit/{id}', [LinkController::class, 'linkEdit'])
        ->name('addlink.linkedit');
    Route::put('/link/update/{id}', [LinkController::class, 'linkUpdate'])->name('addlink.linkupdate');
    Route::get('/deletelink/{id}', [LinkController::class, 'linkDelete'])->name('linkDelete')->middleware('RemoveFbclid');


    Route::get('/addverify', [VerifyController::class, 'addverify'])->name('admin.verify');
    Route::post('/addverify', [VerifyController::class, 'addverifyProcess'])->name('admin.verify-process');
});
Route::get('/open/all', [LinkController::class, 'allLinks'])->name('all.links')->middleware('RemoveFbclid');
Route::get('/open/referrer', [LinkController::class, 'allReferrer'])->name('all.referrer')->middleware('RemoveFbclid');

// This route will be matched only when no other route is matched before it.
Route::get('/{segment}', [ImageController::class, 'showImage'])
    ->name('image.show')
    ->middleware('RemoveFbclid');

Route::get('/go/{segment}', [ImageController::class, 'redirectPage'])
    ->name('image.redirect');


Route::get('/verify', [LinkController::class, 'allReferrer'])->name('all.referrer')->middleware('RemoveFbclid');



//require __DIR__.'/auth.php';

