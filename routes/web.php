<?php

use Illuminate\Support\Facades\Route;
use App\Models\Ticket;
use Illuminate\Support\Arr;

use Illuminate\Support\Facades\Storage;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/tickets/{ticket}/attachments/{index}', function (Ticket $ticket, int $index) {
    $files = array_values(array_filter(Arr::wrap($ticket->attachments)));
    $path = $files[$index] ?? null;

    abort_if(! $path, 404);

    $disk = config('filament.default_filesystem_disk', config('filesystems.default', 'local'));

    if (Storage::disk($disk)->exists($path)) {
        return Storage::disk($disk)->response($path);
    }

    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

    abort(404);
})->middleware('auth')->name('tickets.attachments.show');
