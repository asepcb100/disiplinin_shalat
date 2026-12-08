<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocArticleImage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'doc_article_id',
        'image_path',
        'caption',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(DocArticle::class, 'doc_article_id');
    }
}
