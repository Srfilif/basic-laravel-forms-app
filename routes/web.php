<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\FormFieldController;
use App\Http\Controllers\FormResponseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



// Rutas para la gestión de formularios (requiere autenticación)
Route::middleware(['auth'])->group(function () {
    // Rutas para FormController
    Route::resource('forms', FormController::class);

    // Rutas para FormFieldController (anidadas bajo forms)
    // Usamos 'fields' como nombre de recurso para los campos
    Route::get('forms/{form}/fields/create', [FormFieldController::class, 'create'])->name('forms.fields.create');
    Route::post('forms/{form}/fields', [FormFieldController::class, 'store'])->name('forms.fields.store');
    Route::get('fields/{field}/edit', [FormFieldController::class, 'edit'])->name('fields.edit');
    Route::put('fields/{field}', [FormFieldController::class, 'update'])->name('fields.update');
    Route::delete('fields/{field}', [FormFieldController::class, 'destroy'])->name('fields.destroy');
    
    Route::post('forms/{form}/fields/reorder', [FormFieldController::class, 'reorder'])->name('forms.fields.reorder');


    // Rutas para FormResponseController (visualización de respuestas para el creador)
    Route::get('forms/{form}/responses', [FormResponseController::class, 'index'])->name('forms.responses.index');
    Route::get('responses/{formResponse}', [FormResponseController::class, 'show'])->name('forms.responses.show');
    Route::delete('responses/{formResponse}', [FormResponseController::class, 'destroy'])->name('forms.responses.destroy');
});

// Rutas públicas para que los usuarios completen formularios
Route::get('public/forms/{form}', [FormResponseController::class, 'showPublicForm'])->name('public_forms.show');
Route::post('public/forms/{form}/submit', [FormResponseController::class, 'store'])->name('public_forms.submit');
Route::get('public/forms/{form}/thank-you', [FormResponseController::class, 'thankYou'])->name('public_forms.thank_you');

// Agrega las rutas de autenticación de Laravel Breeze/Jetstream si las estás usando
// require __DIR__.'/auth.php'; // Si usas Laravel Breeze

require __DIR__.'/auth.php';
use App\Http\Controllers\ArchivoController;
// Ruta para visualizar archivos de formularios (protegida con auth)
Route::get('/formularios/archivo/{id}', [ArchivoController::class, 'verArchivo'])
     ->middleware('auth')
     ->name('formularios.archivo')
     ->where('id', '[0-9]+'); // Solo acepta números

// Ruta opcional para descargar archivos (forzar descarga)
Route::get('/formularios/archivo/{id}/descargar', [ArchivoController::class, 'descargarArchivo'])
     ->middleware('auth')
     ->name('formularios.archivo.descargar')
     ->where('id', '[0-9]+');