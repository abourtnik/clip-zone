<?php

namespace App\Models;

use App\Helpers\Number;
use App\Models\Interfaces\Likeable;
use App\Models\Interfaces\Reportable;
use App\Models\Pivots\FavoritePlaylist;
use App\Models\Pivots\Subscription;
use App\Models\Subscription as PremiumSubscription;
use App\Models\Traits\Filterable;
use App\Models\Traits\HasReport;
use App\Models\Traits\MustVerifyPhone;
use App\Models\Traits\MustVerifyUpdatedEmail;
use App\Notifications\Account\VerifyEmailQueued;
use App\Observers\UserObserver;
use Database\Factories\UserFactory;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Lab404\Impersonate\Models\Impersonate;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;
use Propaganistas\LaravelPhone\Casts\E164PhoneNumberCast;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;
use Symfony\Component\Intl\Countries;

/**
 * @mixin IdeHelperUser
 */
#[ObservedBy([UserObserver::class])]
class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail, Reportable
{
    use Billable;
    use CanResetPassword;
    use Filterable;
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRelationships;
    use HasReport;
    use Impersonate;
    use MustVerifyPhone;
    use MustVerifyUpdatedEmail;
    use Notifiable;
    use Searchable;
    use SoftDeletes;

    protected $guarded = ['id', 'is_admin'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'show_subscribers' => 'boolean',
        'banned_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_admin' => 'boolean',
        'phone' => E164PhoneNumberCast::class,
        'phone_verified_at' => 'datetime',
        'videos_max_published_at' => 'datetime',
        'marketing_consented_at' => 'datetime',
        'is_imported' => 'boolean',
    ];

    public const string AVATAR_FOLDER = 'avatars';

    public const string DEFAULT_AVATAR = '/images/default_men.png';

    public const string BANNER_FOLDER = 'banners';

    public const string DEFAULT_BANNER = '/images/default_banner.jpg';

    /**
     * -------------------- RELATIONS --------------------
     */
    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(View::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function subscriptions(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'subscriber_id', 'user_id')
            ->using(Subscription::class)
            ->withPivot(['subscribe_at', 'read_at']);
    }

    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'user_id', 'subscriber_id')
            ->using(Subscription::class)
            ->withPivot(['subscribe_at', 'read_at']);
    }

    public function subscriptions_videos(): HasManyThrough
    {
        return $this->hasManyThrough(Video::class, Subscription::class, 'subscriber_id', 'user_id', 'id', 'user_id');
    }

    public function videos_comments(): HasManyThrough
    {
        return $this->hasManyThrough(Comment::class, Video::class);
    }

    public function videos_views(): HasManyThrough
    {
        return $this->hasManyThrough(View::class, Video::class);
    }

    public function videos_interactions(): HasManyThrough
    {
        return $this->hasManyThrough(Interaction::class, Video::class, 'user_id', 'likeable_id')
            ->where('likeable_type', Video::class);
    }

    public function videos_likes(): HasManyThrough
    {
        return $this->hasManyThrough(Interaction::class, Video::class, 'user_id', 'likeable_id')
            ->where('interactions.status', true)
            ->where('likeable_type', Video::class);
    }

    public function videos_dislikes(): HasManyThrough
    {
        return $this->hasManyThrough(Interaction::class, Video::class, 'user_id', 'likeable_id')
            ->where('interactions.status', false)
            ->where('likeable_type', Video::class);
    }

    public function videos_comments_interactions(): HasManyDeep
    {
        return $this->hasManyDeep(Interaction::class,
            [Video::class, Comment::class],
            ['user_id', 'video_id', 'likeable_id']
        );
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Interaction::class)->where('status', true);
    }

    public function dislikes(): HasMany
    {
        return $this->hasMany(Interaction::class)->where('status', false);
    }

    public function pinned_video(): HasOne
    {
        return $this->hasOne(Video::class, 'id', 'pinned_video_id')
            ->active();
    }

    public function activity(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function user_reports(): HasMany
    {
        return $this->hasMany(Report::class, 'user_id');
    }

    public function video_reports(): HasManyThrough
    {
        return $this->hasManyThrough(Report::class, Video::class, 'user_id', 'reportable_id')
            ->where('reportable_type', Video::class);
    }

    public function playlists(): HasMany
    {
        return $this->hasMany(Playlist::class);
    }

    public function favorites_playlist(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class, 'favorites_playlist', 'user_id', 'playlist_id')
            ->using(FavoritePlaylist::class)
            ->withPivot(['added_at']);
    }

    public function premium_subscription(): HasOne
    {
        return $this->hasOne(PremiumSubscription::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class, 'tokenable_id');
    }

    /**
     * -------------------- ATTRIBUTES --------------------
     */
    public function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('user.avatar', [
                'user' => $this,
                'v' => $this->avatar ? md5($this->avatar) : 'default',
            ])
        );
    }

    public function bannerUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('user.banner', [
                'user' => $this,
                'v' => $this->banner ? md5($this->banner) : 'default',
            ])
        );
    }

    protected function activeVideosCount(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (array_key_exists('active_videos_count', $this->attributes)) {
                    return (int) $this->attributes['active_videos_count'];
                }

                return (int) $this->videos()->active()->count();
            }
        );
    }

    public function firstActiveVideo(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->videos()->active()->latest('published_at')->first()
        );
    }

    public function othersActiveVideos(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->videos()->whereNot('id', $this->first_active_video->id)->active()->latest('published_at')
        );
    }

    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Hash::make($value),
        );
    }

    protected function countryName(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->country ? Countries::getName($this->country, app()->getLocale()) : null,
        );
    }

    protected function route(): Attribute
    {
        return Attribute::make(
            get: fn () => route('user.show', $this)
        );
    }

    protected function isActive(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hasVerifiedEmail() && !$this->is_banned && !$this->trashed()
        );
    }

    protected function isBanned(): Attribute
    {
        return Attribute::make(
            get: fn () => !is_null($this->banned_at)
        );
    }

    protected function type(): Attribute
    {
        return Attribute::make(
            get: fn () => 'user',
        );
    }

    protected function shortDescription(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::limit($this->description, '300', '...')
        );
    }

    protected function isPremium(): Attribute
    {
        return Attribute::make(
            get: fn () => !is_null($this->premium_subscription) && $this->premium_subscription->is_active
        );
    }

    protected function hasCurrentSubscription(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_premium || ($this->premium_subscription && $this->premium_subscription->is_unpaid)
        );
    }

    protected function plan(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_premium ? 'premium' : 'free'
        );
    }

    protected function uploadedVideos(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->videos()
                ->valid()
                ->count()
        );
    }

    protected function uploadedVideosSize(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->videos()
                ->valid()
                ->sum('size')
        );
    }

    protected function json(): Attribute
    {
        return Attribute::make(
            get: fn () => collect([
                'id' => $this->id,
                'avatar' => $this->avatar_url,
                'is_premium' => $this->is_premium,
            ])->toJson()
        );
    }

    protected function acceptsMarketing(): Attribute
    {
        return Attribute::get(fn () => !is_null($this->marketing_consented_at));
    }

    /**
     * -------------------- SCOPES --------------------
     */

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNotNull('email_verified_at')->whereNull('banned_at');
    }

    /**
     * -------------------- METHODS --------------------
     */
    public function isSubscribeTo(User $user): bool
    {
        return $this->subscriptions()->where('user_id', $user->id)->exists();
    }

    public function hasLiked(Likeable $likeable): bool
    {
        return $likeable->likes()
            ->whereRelation('user', 'id', $this->id)
            ->exists();
    }

    public function hasDisliked(Likeable $likeable): bool
    {
        return $likeable->dislikes()
            ->whereRelation('user', 'id', $this->id)
            ->exists();
    }

    public function report(Reportable $reportable): ?Report
    {
        return $reportable->reports()
            ->whereRelation('user', 'id', $this->id)
            ->first();
    }

    public function canImpersonate(): bool
    {
        return $this->is_admin;
    }

    public function canBeImpersonated(): bool
    {
        return !$this->is_admin && !$this->trashed();
    }

    /**
     * Get the customer name that should be synced to Stripe.
     */
    public function stripeName(): string
    {
        return $this->username;
    }

    /**
     * Get the customer name that should be synced to Stripe.
     */
    public function stripePhone(): ?string
    {
        return $this->hasVerifiedPhone() ? $this->phone : null;
    }

    public static function generateSlug(string $username): string
    {
        $slug = Str::ucfirst(Str::camel(Str::slug($username)));

        // Str::slug() generate empty string with non latin character
        if (empty($slug)) {
            return 'user-'.Number::unique();
        }

        if (User::query()->where('slug', $slug)->exists()) {
            return $slug.'-'.Number::unique();
        }

        return $slug;
    }

    /**
     * -------------------- LARAVEL SCOUT --------------------
     */

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return 'users';
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'username' => htmlspecialchars($this->username, ENT_QUOTES, 'UTF-8'),
            'slug' => htmlspecialchars($this->slug, ENT_QUOTES, 'UTF-8'),
            'avatar' => $this->avatar_url,
            'description' => htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8'),
            'website' => htmlspecialchars($this->website, ENT_QUOTES, 'UTF-8'),
            'url' => $this->route,
            'subscribers' => $this->show_subscribers ? $this->subscribers_count : null,
            'videos' => $this->active_videos_count,
            'created_at' => $this->created_at->timestamp,
        ];
    }

    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        return $query
            ->active()
            ->whereHas('videos', function (Builder $query) {
                $query->active();
            })
            ->withCount([
                'subscribers',
                'videos',
                'videos as active_videos_count' => fn (Builder $query) => $query->active(),
            ]);
    }

    public function makeSearchableUsing(Collection $models): Collection
    {
        return $models->loadCount([
            'subscribers',
            'videos',
            'videos as active_videos_count' => fn (Builder $query) => $query->active(),
        ]);
    }

    public function shouldBeSearchable(): bool
    {
        return $this->is_active && $this->active_videos_count > 0;
    }

    public function searchIndexShouldBeUpdated(): bool
    {
        return $this->wasChanged([
            'username',
            'slug',
            'avatar',
            'description',
            'website',
            'show_subscribers',
            'email_verified_at',
            'banned_at',
            'deleted_at',
        ]);
    }

    public function reIndex(): bool
    {
        $this->loadCount([
            'subscribers',
            'videos',
            'videos as active_videos_count' => fn (Builder $query) => $query->active(),
        ]);

        if ($this->shouldBeSearchable()) {
            $this->searchable();

            return true;
        }

        $this->unsearchable();

        return false;
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailQueued);
    }

    public function preferredLocale(): string
    {
        return $this->language ?? config('app.locale');
    }
}
