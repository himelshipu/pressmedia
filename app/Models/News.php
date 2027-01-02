<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NewsStatus;
use App\Events\NewsPublished;
use Database\Factories\NewsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Laravel\Scout\Searchable;

/**
 * The text of an item lives in news_bodies and is never joined into lists.
 *
 * @property int $id
 * @property int $category_id
 * @property int|null $event_id
 * @property int|null $reporter_id
 * @property string|null $byline_text
 * @property int|null $user_id
 * @property string|null $shoulder
 * @property string $title
 * @property string|null $sub_title
 * @property string|null $slug
 * @property string|null $excerpt
 * @property int|null $thumbnail_id
 * @property string|null $thumbnail_caption
 * @property NewsStatus $status
 * @property bool $is_breaking
 * @property bool $is_lead
 * @property bool $is_live
 * @property bool $send_push
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property Carbon|null $published_at
 * @property Carbon|null $announced_at
 */
#[Fillable([
    'category_id', 'event_id', 'reporter_id', 'byline_text', 'shoulder', 'title', 'sub_title', 'slug', 'excerpt',
    'thumbnail_id', 'thumbnail_caption', 'is_breaking', 'is_lead', 'is_live', 'send_push', 'meta_title', 'meta_description',
    'published_at',
])]
class News extends Model
{
    /** @use HasFactory<NewsFactory> */
    use HasFactory;

    use Searchable;

    use SoftDeletes;

    protected $table = 'news';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'draft',
        'is_breaking' => false,
        'is_lead' => false,
        'is_live' => false,
        'send_push' => false,
    ];

    /**
     * Only real columns: the database driver searches these with LIKE.
     *
     * @return array<string, string|null>
     */
    public function toSearchableArray(): array
    {
        return $this->only(['shoulder', 'title', 'sub_title', 'excerpt']);
    }

    public function shouldBeSearchable(): bool
    {
        return $this->isVisible();
    }

    /**
     * Readers can see it now.
     *
     * @param  Builder<News>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', NewsStatus::Published)->where('published_at', '<=', now());
    }

    /**
     * @param  Builder<News>  $query
     */
    public function scopeScheduled(Builder $query): void
    {
        $query->where('status', NewsStatus::Published)->where('published_at', '>', now());
    }

    /**
     * What a public list shows, newest first. The text is never loaded.
     *
     * @param  Builder<News>  $query
     */
    public function scopeForList(Builder $query): void
    {
        $query->published()
            ->select(['id', 'category_id', 'reporter_id', 'byline_text', 'shoulder', 'title', 'slug', 'excerpt', 'thumbnail_id', 'is_live', 'published_at'])
            ->with(['category:id,name,slug,parent_id', 'reporter:id,name,slug,photo,designation', 'thumbnail'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * The public address. Needs the category loaded.
     */
    public function url(): string
    {
        return route('news.show', array_filter([
            'category' => $this->category?->slug,
            'news' => $this->id,
            'slug' => $this->slug,
        ], fn ($part) => $part !== null && $part !== ''));
    }

    public function isVisible(): bool
    {
        return $this->status === NewsStatus::Published && $this->published_at !== null && $this->published_at->lte(now());
    }

    /**
     * @return 'draft'|'scheduled'|'published'
     */
    public function state(): string
    {
        return match (true) {
            $this->status === NewsStatus::Draft => 'draft',
            $this->isVisible() => 'published',
            default => 'scheduled',
        };
    }

    /**
     * Dispatch NewsPublished once, however many processes try at the same time.
     */
    public function announce(): bool
    {
        if (! $this->isVisible()) {
            return false;
        }

        $claimed = self::query()->whereKey($this->getKey())->whereNull('announced_at')
            ->toBase()->update(['announced_at' => now()]);

        if ($claimed === 0) {
            return false;
        }

        $this->announced_at = now();
        $this->syncOriginalAttribute('announced_at');
        NewsPublished::dispatch($this);

        return true;
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Reporter, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(Reporter::class);
    }

    /**
     * @return BelongsTo<SpecialEvent, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(SpecialEvent::class, 'event_id');
    }

    /**
     * Null when a hidden account published it.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'thumbnail_id');
    }

    /**
     * @return HasOne<NewsBody, $this>
     */
    public function body(): HasOne
    {
        return $this->hasOne(NewsBody::class);
    }

    /**
     * Newest first.
     *
     * @return HasMany<LiveUpdate, $this>
     */
    public function liveUpdates(): HasMany
    {
        return $this->hasMany(LiveUpdate::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * @return HasMany<DailyView, $this>
     */
    public function dailyViews(): HasMany
    {
        return $this->hasMany(DailyView::class);
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => NewsStatus::class,
            'is_breaking' => 'boolean',
            'is_lead' => 'boolean',
            'is_live' => 'boolean',
            'send_push' => 'boolean',
            'published_at' => 'datetime',
            'announced_at' => 'datetime',
        ];
    }
}
