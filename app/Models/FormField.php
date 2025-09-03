<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormField extends Model
{
    protected $fillable = [
        'form_id',
        'type',
        'label',
        'placeholder',
        'required',
        'order'
    ];

    protected $casts = [
        'required' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relaciones
    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(FormFieldOption::class)->orderBy('order');
    }
public function isFile(): bool
{
    return $this->type === 'file';
}
    public function answers(): HasMany
    {
        return $this->hasMany(FormResponseAnswer::class);
    }

    // Métodos auxiliares
    public function hasOptions(): bool
    {
        return in_array($this->type, ['select', 'radio', 'checkbox']);
    }

    public function isRequired(): bool
    {
        return $this->required;
    }
}