<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormResponseAnswer extends Model
{
    protected $fillable = [
        'form_response_id',
        'form_field_id',
        'answer_value'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relaciones
    public function formResponse(): BelongsTo
    {
        return $this->belongsTo(FormResponse::class);
    }

    public function formField(): BelongsTo
    {
        return $this->belongsTo(FormField::class);
    }

    // Métodos auxiliares
    public function getParsedValue()
    {
        // Si es JSON (para checkboxes múltiples), decodificar
        $decoded = json_decode($this->answer_value, true);
        return $decoded !== null ? $decoded : $this->answer_value;
    }

    public function setArrayValue(array $value): void
    {
        $this->answer_value = json_encode($value);
    }
}