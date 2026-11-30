<?php

namespace App\Models;

use App\Enums\ThumbnailStatus;
use App\Enums\VideoStatus;
use App\Parsers\LinkParser;
use App\Parsers\TimeCodeParser;
use App\Parsers\Parser;
use App\Models\Interfaces\Reportable;
use App\Models\Traits\Filterable;
use App\Models\Traits\HasLike;
use App\Models\Interfaces\Likeable;
use App\Models\Traits\HasReport;
use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Symfony\Component\Intl\Languages;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\VideoUserIndexObserver;

/**
 * @mixin IdeHelperVideo
 */

#[ObservedBy([VideoUserIndexObserver::class])]
class Video extends Model implements Likeable, Reportable
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;
    use HasLike;
    use HasReport;
    use Filterable;
    use Searchable;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'allow_comments' => 'boolean',
        'show_likes' => 'boolean',
        'is_live' => 'boolean',
        'is_short' => 'boolean',
        'is_ia' => 'boolean',
        'show_ad' => 'boolean',
        'status' => VideoStatus::class,
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'banned_at' => 'datetime',
        'uploaded_at' => 'datetime'
    ];

    /**
     * The relationships that should always be loaded.
     *
     * @var array
     */
    protected $with = ['thumbnail'];

    public const string THUMBNAIL_FOLDER = 'thumbnails';
    public const string VIDEO_FOLDER = 'videos';
    public const string CHUNK_FOLDER = 'chunks';
    public const string AUDIO_FOLDER = 'audios';
    public const string MIMETYPE = 'video/mp4';
    public const array AVAILABLE_LANGUAGES = ['ar', 'en', 'fr', 'zh', 'nl', 'de', 'hi', 'it', 'ko', 'es', 'pt', 'ru'];

    public static function languages (): array {
        return array_filter(Languages::getNames(app()->getLocale()), function ($code) {
            return in_array($code, self::AVAILABLE_LANGUAGES);
        }, ARRAY_FILTER_USE_KEY);
    }

    public const int GENERATED_THUMBNAILS = 3;

    /**
     * -------------------- RELATIONS --------------------
     */

    public function user (): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function category (): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    public function viewsHistory (): HasMany {
        return $this->hasMany(View::class, 'video_id');
    }

    public function comments () : HasMany {
        return $this->hasMany(Comment::class, 'video_id');
    }

    public function pinned_comment () : HasOne {
        return $this->hasOne(Comment::class, 'id', 'pinned_comment_id');
    }

    public function comment_interactions (): HasManyThrough {
        return $this->hasManyThrough(Interaction::class, Comment::class, 'video_id', 'likeable_id')
            ->where('likeable_type', Comment::class);
    }

    public function playlists() : BelongsToMany {
        return $this->belongsToMany(Playlist::class, 'playlist_has_videos', 'video_id', 'playlist_id');
    }

    public function subtitles () : HasMany {
        return $this->hasMany(Subtitle::class, 'video_id');
    }

    public function thumbnails () : HasMany {
        return $this->hasMany(Thumbnail::class, 'video_id');
    }

    public function thumbnail () : HasOne {
        return $this->hasOne(Thumbnail::class, 'video_id')->where(['is_active' => true]);
    }

    public function uploadedThumbnail () : HasOne {
        return $this->hasOne(Thumbnail::class, 'video_id')->where(['status' => ThumbnailStatus::UPLOADED]);
    }

    /**
     * -------------------- ATTRIBUTES --------------------
     */

    protected function fileUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('video.file', $this)
        );
    }

    protected function path(): Attribute
    {
        return Attribute::make(
            get: fn () => self::VIDEO_FOLDER.DIRECTORY_SEPARATOR.$this->file
        );
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail ? route('video.thumbnail', $this) : null
        );
    }

    protected function audioPath(): Attribute
    {
        return Attribute::make(
            get: fn () => self::AUDIO_FOLDER.DIRECTORY_SEPARATOR.$this->audio
        );
    }

    protected function isActive(): Attribute
    {
        return Attribute::make(
            get: fn () => !$this->is_uploading
                && !$this->trashed()
                && $this->status === VideoStatus::PUBLIC,
        );
    }

    protected function isPublic(): Attribute
    {
        return Attribute::make(
            get: fn () => !$this->is_uploading
                && !$this->trashed()
                && in_array($this->status, [VideoStatus::PUBLIC, VideoStatus::UNLISTED], true),
        );
    }

    protected function isCreated(): Attribute
    {
        return Attribute::make(
            get: fn () => !in_array($this->status, [VideoStatus::DRAFT, VideoStatus::FAILED]) && !$this->is_uploading
        );
    }

    protected function isScheduled(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::SCHEDULED

        );
    }

    protected function isUnlisted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::UNLISTED

        );
    }

    protected function isPrivate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::PRIVATE

        );
    }

    protected function isDraft(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::DRAFT

        );
    }

    protected function isBanned(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::BANNED
        );
    }

    protected function isUploading(): Attribute
    {
        return Attribute::make(
            get: fn () => is_null($this->uploaded_at)
        );
    }

    protected function isUploaded(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status !== VideoStatus::FAILED && !$this->is_uploading
        );
    }

    protected function isFailed(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === VideoStatus::FAILED
        );
    }

    protected function duration(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if ($value >= 3600) {
                    return  floor($value / 3600). ':' .sprintf("%02d", floor(($value % 3600) / 60)). ':' .sprintf("%02d", ($value % 3600) % 60);
                }
                else {
                    return floor($value / 60).':'. sprintf("%02d", $value % 60);
                }
            }
        );
    }

    protected function shortDescription(): Attribute
    {
        return Attribute::make(
            get: fn () => Parser::apply(Str::limit($this->description, 200), [LinkParser::class, TimeCodeParser::class])
        );
    }

    protected function parsedDescription(): Attribute
    {
        return Attribute::make(
            get: fn () => Parser::apply($this->description, [LinkParser::class, TimeCodeParser::class])
        );
    }

    protected function descriptionIsLong(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::length($this->description) > 247,
        );
    }

    protected function shortTitle(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::limit($this->title, '69', '...')
        );
    }

    protected function route(): Attribute
    {
        return Attribute::make(
            get: fn () => route('video.show', ['slug' => $this->slug, 'video' => $this]),
        );
    }

    public function routeWithParams(array $params = []): string
    {
        return route('video.show', array_merge(['slug' => $this->slug, 'video' => $this], $params));
    }

    protected function type(): Attribute
    {
        return Attribute::make(
            get: fn () => 'video',
        );
    }

    protected function isPinned(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->user->pinned_video?->is($this)
        );
    }

    protected function languageName(): Attribute
    {
        return Attribute::make(
            get: fn () => ucfirst(Languages::getName($this->language, app()->getLocale())),
        );
    }

    protected function date(): Attribute
    {
        return Attribute::get(fn () => $this->{$this->status->dateColumn()});
    }

    /**
     * -------------------- SCOPES --------------------
     */

    /**
     * Scope a query to only include active videos.
     *
     * @param QueryBuilder|Builder $query
     * @return QueryBuilder|Builder
     */
    public function scopeActive(QueryBuilder|Builder $query): QueryBuilder|Builder
    {
        return $query
            ->where('status', VideoStatus::PUBLIC)
            ->whereNotNull('uploaded_at');
    }

    /**
     * Scope a query to only include public videos.
     *
     * @param Builder $query
     * @param bool $includeAuthVideo
     * @return Builder
     */
    public function scopePublic(Builder $query, bool $includeAuthVideo = false): Builder
    {
        return $query->where(function (Builder $q) use ($includeAuthVideo) {
                $q->whereIn('status', [VideoStatus::PUBLIC, VideoStatus::UNLISTED])
                  ->whereNotNull('uploaded_at')
                   ->when($includeAuthVideo && Auth::check(), fn (Builder $q) => $q->orWhere('user_id', Auth::id()));
        });
    }

    /**
     * Scope a query to only include not active videos.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeNotActive(Builder $query): Builder
    {
        return $query->whereIn('status', [VideoStatus::PRIVATE, VideoStatus::BANNED, VideoStatus::DRAFT, VideoStatus::FAILED])
            ->orWhere(function($query) {
                $query->where('status', VideoStatus::SCHEDULED)
                    ->where('scheduled_at', '>', now());
            })
            ->orWhereNull('uploaded_at');
    }

    /**
     * Scope a query to only include valid videos.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeValid(Builder $query): Builder
    {
        return $query->whereNot('status', VideoStatus::FAILED);
    }

    /**
     * Scope a query to only include valid videos.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithoutShorts(Builder $query): Builder
    {
        return $query->where('is_short', false);
    }

    /**
     * -------------------- LARAVEL SCOUT --------------------
     */

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return 'videos';
    }

    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        return $query
            ->active()
            ->with(['user:id,username', 'category:id,title']);
    }

    /**
     * Modify the collection of models being made searchable.
     */
    public function makeSearchableUsing(Collection $models): Collection
    {
        return $models
            ->load([
                'user:id,username',
                'category:id,title'
            ]);
    }

    public function toSearchableArray() : array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8'),
            'category' => $this->category?->title,
            'user' => htmlspecialchars($this->user->username, ENT_QUOTES, 'UTF-8'),
            'views' => $this->views,
            'duration' => (int) $this->getRawOriginal('duration'),
            'formated_duration' => $this->duration,
            'url' => $this->route,
            'thumbnail' => $this->thumbnail_url,
            'published_at' => $this->published_at->timestamp
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->is_active;
    }

    public function searchIndexShouldBeUpdated(): bool
    {
        return $this->wasChanged([
            'title',
            'description',
            'category_id',
            'views',
            'thumbnail',
            'published_at',
            'status',
            'banned_at',
            'deleted_at',
        ]);
    }
}
