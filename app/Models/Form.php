<?php
// app/Models/Form.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Form extends Model
{
    protected $fillable = [
        'title',
        'description',
        'user_id',
        'primary_color',
        'secondary_color',
        'font_family',
        'background_image',
        'banner_image',
        'show_banner',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'show_banner' => 'boolean',
    ];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class)->orderBy('order');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(FormResponse::class);
    }

    // Métodos auxiliares
    public function getFieldsCount(): int
    {
        return $this->fields()->count();
    }

    public function getResponsesCount(): int
    {
        return $this->responses()->count();
    }
}
