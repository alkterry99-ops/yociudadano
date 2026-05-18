<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class MensualMedia extends Model
{
    protected $fillable = ['mensual_id', 'type', 'file', 'url', 'caption', 'title', 'order'];

    protected function fileUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->file
                ? (str_starts_with($this->file, 'http') ? $this->file : asset('storage/' . $this->file))
                : $this->url,
        );
    }
}
