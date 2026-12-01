<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'choice_type',
        'is_required',
        'choices',
        'choices.*',
        'form_id'
    ];

    protected function consts(): array
    {
        return [
            'is_required' => 'boolean'
        ];
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }
}
