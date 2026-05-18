<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensualNote extends Model
{
    public $timestamps  = false;
    protected $table    = 'mensual_notes';
    protected $fillable = ['mensual_id', 'article_id', 'order'];
}
