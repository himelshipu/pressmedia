<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\NewsStatus;
use App\Events\NewsUpdated;
use App\Models\News;
use App\Models\Tag;
use App\Models\User;
use App\Support\Home\Pins;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Saves a news item with its text and tags, then says what happened.
 */
class NewsWriter
{
    public function __construct(private readonly BodySanitizer $sanitizer, private readonly Pins $pins)
    {
    }

    /**
     * @param  array<string, mixed>  $data  Validated by NewsRequest.
     * @param  'save'|'publish'|'unpublish'  $action  "save" keeps the current status.
     */
    public function save(News $news, array $data, string $action, User $user): News
    {
        $wasAnnounced = $news->announced_at !== null;
        $wasDraft = $news->status === NewsStatus::Draft;

        DB::transaction(function () use ($news, $data, $action, $user, $wasDraft): void {
            $body = $this->sanitizer->clean((string) ($data['body'] ?? ''));
            $attributes = Arr::except($data, ['body', 'tags', 'action', 'published_at', 'pin_section', 'pin_position', 'pin_expires_at']);

            if (! empty($attributes['reporter_id'])) {
                $attributes['byline_text'] = null;
            }

            $attributes['excerpt'] = ($attributes['excerpt'] ?? null)
                ?: (Str::limit(BodySanitizer::plainText(ArticleBody::withoutEmbeds($body)), 200) ?: null);

            $news->fill($attributes);

            if ($action !== 'save') {
                $news->status = $action === 'publish' ? NewsStatus::Published : NewsStatus::Draft;
            }

            if (! empty($data['published_at'])) {
                $news->published_at = $data['published_at'];
            } elseif ($news->status === NewsStatus::Published && $news->published_at === null) {
                $news->published_at = now();
            }

            // The publisher is whoever takes it out of draft; before that, its author.
            if (! $news->exists || ($wasDraft && $news->status === NewsStatus::Published)) {
                $news->user_id = $user->id;
            }

            // Withdrawn or moved to the future: announce again when it appears.
            if (! $news->isVisible()) {
                $news->announced_at = null;
            }

            $news->save();
            $news->body()->updateOrCreate([], ['body' => $body]);

            if (array_key_exists('pin_section', $data)) {
                $this->pins->set(
                    $news,
                    empty($data['pin_section']) ? null : (int) $data['pin_section'],
                    (int) ($data['pin_position'] ?? 1),
                    $data['pin_expires_at'] ?? null,
                );
            }

            if (array_key_exists('tags', $data)) {
                /** @var list<string> $names */
                $names = $data['tags'] ?? [];
                $news->tags()->sync(collect($names)->map(fn (string $name) => Tag::named($name)->id)->unique()->all());
            }
        });

        $news->unsetRelation('body')->unsetRelation('tags');

        if (! $news->announce() && $wasAnnounced) {
            NewsUpdated::dispatch($news);
        }

        return $news;
    }
}
