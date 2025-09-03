<?php

namespace App\Http\Controllers;

use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArchivoController extends Controller
{
    /**
     * Visualizar archivo de FormAnswer
     * 
     * @param int $id ID del FormAnswer
     * @return BinaryFileResponse|Response
     */
    public function verArchivo($id)
    {
        try {
            // Buscar el FormAnswer con sus relaciones
            $formAnswer = FormResponse::with(['formResponse.form'])
                ->findOrFail($id);
            
            // Obtener el Form a través de las relaciones
            $form = $formAnswer->formResponse->form;
            
            // Verificar que el usuario autenticado sea el propietario del formulario
            if (auth()->id() !== $form->user_id) {
                abort(403, 'No tienes permisos para acceder a este archivo.');
            }
            
            // Obtener la ruta del archivo desde answer_value
            $filePath = $formAnswer->answer_value;
            
            // Verificar que el archivo existe en el storage
            if (!Storage::exists($filePath)) {
                abort(404, 'El archivo no fue encontrado.');
            }
            
            // Obtener la ruta completa del archivo
            $fullPath = Storage::path($filePath);
            
            // Obtener el nombre original del archivo (opcional)
            $fileName = basename($filePath);
            
            // Retornar el archivo para visualización en el navegador
            return response()->file($fullPath, [
                'Content-Type' => Storage::mimeType($filePath),
                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'La respuesta del formulario no fue encontrada.');
        } catch (\Exception $e) {
            // Log del error para debugging
            \Log::error('Error al acceder al archivo: ' . $e->getMessage(), [
                'form_answer_id' => $id,
                'user_id' => auth()->id()
            ]);
            
            abort(500, 'Error interno del servidor.');
        }
    }
    
    /**
     * Descargar archivo de FormAnswer
     * 
     * @param int $id ID del FormAnswer
     * @return BinaryFileResponse|Response
     */
    public function descargarArchivo($id)
    {
        try {
            // Buscar el FormAnswer con sus relaciones
            $formAnswer = FormResponse::with(['formResponse.form'])
                ->findOrFail($id);
            
            // Obtener el Form a través de las relaciones
            $form = $formAnswer->formResponse->form;
            
            // Verificar que el usuario autenticado sea el propietario del formulario
            if (auth()->id() !== $form->user_id) {
                abort(403, 'No tienes permisos para acceder a este archivo.');
            }
            
            // Obtener la ruta del archivo desde answer_value
            $filePath = $formAnswer->answer_value;
            
            // Verificar que el archivo existe en el storage
            if (!Storage::exists($filePath)) {
                abort(404, 'El archivo no fue encontrado.');
            }
            
            // Obtener el nombre original del archivo
            $fileName = basename($filePath);
            
            // Retornar el archivo para descarga
            return Storage::download($filePath, $fileName);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'La respuesta del formulario no fue encontrada.');
        } catch (\Exception $e) {
            // Log del error para debugging
            \Log::error('Error al descargar el archivo: ' . $e->getMessage(), [
                'form_answer_id' => $id,
                'user_id' => auth()->id()
            ]);
            
            abort(500, 'Error interno del servidor.');
        }
    }
}