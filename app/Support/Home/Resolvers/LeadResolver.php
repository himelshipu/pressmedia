<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\HomeSection;
use App\Models\News;
use Illuminate\Database\Eloquent\Collection;

/**
 * Stories marked "lead" come first; the newest others make up the number.
 */
class LeadResolver extends SectionResolver
{
    protected function fill(HomeSection $section, int $limit, array $exclude): Collection
    {
        $leads = News::query()->forList()->whereKeyNot($exclude)->where('is_lead', true)->limit($limit)->get();

        if ($leads->count() < $limit) {
            $leads = $leads->concat(parent::fill($section, $limit - $leads->count(), [...$exclude, ...$leads->modelKeys()]));
        }

        return $leads;
    }
}
