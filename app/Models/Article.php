<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    public const CATEGORIES = ['Awareness', 'Prevention', 'Treatment', 'Patient Care'];

    protected $fillable = [
        'title', 'slug', 'category', 'icon', 'speciality_id', 'excerpt', 'body',
        'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $a) {
            if (blank($a->slug)) {
                $base = Str::slug($a->title);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $a->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $a->slug = $slug;
            }
            if ($a->is_published && ! $a->published_at) {
                $a->published_at = now();
            }
        });
    }

    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->where('published_at', '<=', now())->latest('published_at');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Article body is Markdown; raw HTML is stripped for safety. */
    public function bodyHtml(): string
    {
        return Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    public function readTime(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
