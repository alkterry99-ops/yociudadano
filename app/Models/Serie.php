<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Serie extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'cover_image', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_series', 'series_id', 'article_id')
                    ->withPivot('order')
                    ->orderBy('article_series.order');
    }

    public function publishedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_series', 'series_id', 'article_id')
                    ->withPivot('order')
                    ->orderBy('article_series.order')
                    ->scopes(['published']);
    }

    protected function coverImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->cover_image
                ? (str_starts_with($this->cover_image, 'http') ? $this->cover_image : asset('storage/' . $this->cover_image))
                : null,
        );
    }
}
