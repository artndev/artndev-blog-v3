<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $article_id
 * @property string $heading
 * @property string $body
 * @property int $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereArticleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ArticleSection whereUpdatedAt($value)
 * @property-read \App\Models\Article $article
 * @mixin \Eloquent
 */
#[Fillable(['article_id', 'heading', 'body', 'position'])]
class ArticleSection extends Model
{
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
