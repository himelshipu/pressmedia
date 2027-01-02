<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Models as plain arrays, and back again, because the cache does not rebuild
 * objects. Loaded relations go along.
 *
 * @phpstan-type Shot array{class: class-string<Model>, attributes: array<string, mixed>, relations: array<string, mixed>}
 */
class Snapshot
{
    /**
     * @return Shot
     */
    public static function of(Model $model): array
    {
        $relations = [];

        foreach ($model->getRelations() as $name => $related) {
            $relations[$name] = match (true) {
                $related instanceof Collection => ['many' => self::ofMany($related)],
                $related instanceof Model => ['one' => self::of($related)],
                default => null,
            };
        }

        return ['class' => $model::class, 'attributes' => $model->getAttributes(), 'relations' => $relations];
    }

    /**
     * @param  iterable<Model>  $models
     * @return list<Shot>
     */
    public static function ofMany(iterable $models): array
    {
        $shots = [];

        foreach ($models as $model) {
            $shots[] = self::of($model);
        }

        return $shots;
    }

    /**
     * @param  Shot  $shot
     */
    public static function restore(array $shot): Model
    {
        $model = (new $shot['class']())->newFromBuilder($shot['attributes']);

        foreach ($shot['relations'] as $name => $related) {
            $model->setRelation($name, match (true) {
                isset($related['many']) => self::restoreMany($related['many']),
                isset($related['one']) => self::restore($related['one']),
                default => null,
            });
        }

        return $model;
    }

    /**
     * @param  list<Shot>  $shots
     * @return Collection<int, Model>
     */
    public static function restoreMany(array $shots): Collection
    {
        return new Collection(array_map(self::restore(...), $shots));
    }
}
