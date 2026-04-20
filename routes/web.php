<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\DocumentStatusController;
use App\Http\Controllers\DocumentPriorityController;
use App\Http\Controllers\DocumentRecipientController;
use App\Http\Controllers\DocumentSenderController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\MoneyController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\DashboardController;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\Fortify;


Route::get('/', function () {
    return view('auth.login');
});


Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');


/*اگر میخاستی که رول بندی کنی کافی است که این را علاوه کنی > ['auth', 'verified', 'role:admin']*/



Route::middleware(['auth'])->group(function () {

    Route::resource('user', UserController::class);

    //Register route
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// document routes
    Route::get('/document/create', [DocumentController::class, 'create'])->name('document.create');
    Route::get('/document/index', [DocumentController::class, 'index'])->name('document.index');

//Car routes
    Route::get('/car/create', [CarController::class, 'create'])->name('car.create');
    Route::get('/car/index', [CarController::class, 'index'])->name('car.index');

//money routes
    Route::get('/money/create', [MoneyController::class, 'create'])->name('money.create');
    Route::get('/money/index', [MoneyController::class, 'index'])->name('money.index');

    // document type
     Route::resource('documentType', DocumentTypeController::class);

    // document Status
    Route::resource('documentStatus', DocumentStatusController::class);

    // document priortity
    Route::resource('documentPriority', DocumentPriorityController::class);

    // document recipient
    Route::resource('documentRecipient', DocumentRecipientController::class);

    // document sender
    Route::resource('documentSender', DocumentSenderController::class);

    // folder
    Route::resource('folders', FolderController::class);


    // document
    Route::resource('document', DocumentController::class);

    // folder routes
    Route::get('documents/folder_view', [DocumentController::class, 'folderView'])->name('documents.folder_view');
    Route::get('/documents/sender/{senderId}/recipients', [DocumentController::class, 'recipientsBySender']);
    Route::get('/documents/{senderId}/{recipientId}/years', [DocumentController::class, 'yearsBySenderRecipient']);
    Route::get('/documents/{senderId}/{recipientId}/{year}/months', [DocumentController::class, 'monthsByYear']);
    Route::get('/documents/{senderId}/{recipientId}/{year}/{month}/documents', [DocumentController::class, 'documentsByMonth']);
    Route::get('/documents/{recipient}/{year}/{month}', [DocumentController::class, 'getByRecipient']);
    Route::get('download_document/{filename}', [DocumentController::class, 'downloadDocument'])->name('document.download');
    Route::get('view_document/{filename}', [DocumentController::class, 'viewDocument'])->name('document.view');


});


