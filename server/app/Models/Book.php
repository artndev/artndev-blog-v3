<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $author
 * @property string $publisher
 * @property int $published_year
 * @property int $finished_year
 * @property int|null $rating
 * @property string $what_stayed
 * @property string $in_short
 * @property string $read_it_if
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereAuthor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereFinishedYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereInShort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book wherePublishedYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book wherePublisher($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereReadItIf($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Book whereWhatStayed($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'title',
    'author',
    'publisher',
    'published_year',
    'finished_year',
    'rating',
    'in_short',
    'what_stayed',
    'read_it_if',
])]
class Book extends Model
{
    //
}
