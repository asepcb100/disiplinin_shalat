<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocCategory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(DocArticle::class, 'category_id')->orderBy('order');
    }

    public function publishedArticles(): HasMany
    {
        return $this->hasMany(DocArticle::class, 'category_id')
            ->where('is_published', true)
            ->orderBy('order');
    }
}
