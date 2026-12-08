<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class DocArticle extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'content',
        'featured_image',
        'target_role',
        'badge',
        'keywords',
        'order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(DocArticleImage::class, 'doc_article_id')->orderBy('order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getRenderedContentAttribute(): string
    {
        return Str::markdown($this->content ?? '');
    }

    public function getEffectiveBadgeAttribute(): ?string
    {
        if (! empty($this->badge)) {
            return $this->badge;
        }

        if ($this->created_at && $this->created_at->greaterThan(now()->subDays(14))) {
            return 'Baru';
        }

        if ($this->updated_at && $this->updated_at->greaterThan($this->created_at) && $this->updated_at->greaterThan(now()->subDays(7))) {
            return 'Update';
        }

        return null;
    }
}
