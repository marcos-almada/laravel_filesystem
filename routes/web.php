<?php

use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FileController::class, 'index'])->name('home');

Route::get('/storage_local_create', [FileController::class, 'storageLocalCreate'])->name('storage.local.create');

Route::get('/storage_local_append', [FileController::class, 'storageLocalAppend'])->name('storage.local.append');

Route::get('/storage_local_read', [FileController::class, 'storageLocalRead'])->name('storage.local.read');

Route::get('/storage_local_read_multi', [FileController::class, 'storageLocalReadMulti'])->name('storage.local.read_multi');

Route::get('/storage_local_check_file', [FileController::class, 'storageLocalCheckFile'])->name('storage.local.check_file');

Route::get('/storage_local_store_json', [FileController::class, 'storeJSON'])->name('storage.local.store_json');

Route::get('/storage_local_read_json', [FileController::class, 'readJSON'])->name('storage.local.read_json');

Route::get('/storage_local_list', [FileController::class, 'listFiles'])->name('storage.local.list');

Route::get('/storage_local_delete/{filename}', [FileController::class, 'deleteFile'])->name('storage.local.delete');

//folder operations
Route::get('/storage_local_create_folder', [FileController::class, 'createFolder'])->name('storage.local.create_folder');
Route::get('/storage_local_delete_folder', [FileController::class, 'deleteFolder'])->name('storage.local.delete_folder');


// metadata operations
Route::get('/storage_local_list_files_metadata', [FileController::class, 'listFilesMetadata'])->name('storage.local.list_files_metadata');

Route::get('/storage_local_list_for_download', [FileController::class, 'listFilesForDownload'])->name('storage.local.list_for_download');

// download file
Route::get('/storage_local_download/{file}', function($file) {
    return response()->download(storage_path('app/public/' . $file));
})->name('storage.local.download');

// upload file
Route::post('/storage_local_upload', [FileController::class, 'uploadFile'])->name('storage.local.upload');
