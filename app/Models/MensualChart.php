<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensualChart extends Model
{
    protected $fillable = ['mensual_id', 'title', 'chart_type', 'labels', 'datasets', 'order'];
    protected $casts    = ['labels' => 'array', 'datasets' => 'array'];
}
