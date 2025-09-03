<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormResponse extends Model
{
    protected $fillable = [
        'form_id',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relaciones
    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(FormResponseAnswer::class);
    }

    // Métodos auxiliares
    public function getAnswerForField(int $fieldId): ?FormResponseAnswer
    {
        return $this->answers()->where('form_field_id', $fieldId)->first();
    }

    public function getAnswersArray(): array
    {
        return $this->answers()->with('formField')->get()->mapWithKeys(function ($answer) {
            return [$answer->formField->label => $answer->getParsedValue()];
        })->toArray();
    }
}