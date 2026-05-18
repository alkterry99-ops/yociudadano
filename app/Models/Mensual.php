<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Mensual extends Model
{
    protected $table = 'mensuales';

    protected $fillable = [
        'title', 'slug', 'description', 'month', 'cover_image',
        'is_published', 'published_at', 'podcast_file', 'podcast_title',
    ];

    protected $casts = [
        'month'        => 'date',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function charts()    { return $this->hasMany(MensualChart::class)->orderBy('order'); }
    public function notes()     { return $this->belongsToMany(Article::class, 'mensual_notes')->withPivot('order')->orderBy('mensual_notes.order'); }
    public function media()     { return $this->hasMany(MensualMedia::class)->orderBy('order'); }
    public function photos()    { return $this->hasMany(MensualMedia::class)->where('type', 'photo')->orderBy('order'); }
    public function videos()    { return $this->hasMany(MensualMedia::class)->where('type', 'video')->orderBy('order'); }
    public function downloads() { return $this->hasMany(MensualDownload::class)->orderBy('order'); }

    protected function coverImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->cover_image
                ? (str_starts_with($this->cover_image, 'http') ? $this->cover_image : asset('storage/' . $this->cover_image))
                : null,
        );
    }

    protected function podcastUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->podcast_file
                ? (str_starts_with($this->podcast_file, 'http') ? $this->podcast_file : asset('storage/' . $this->podcast_file))
                : null,
        );
    }
}
