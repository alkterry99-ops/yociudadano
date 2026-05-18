<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class MensualDownload extends Model
{
    protected $fillable = ['mensual_id', 'label', 'file', 'url', 'icon', 'order'];

    protected function downloadUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->file
                ? asset('storage/' . $this->file)
                : $this->url,
        );
    }
}
