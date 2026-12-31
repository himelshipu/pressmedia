<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Media;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MediaUploaded
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly Media $media)
    {
    }
}
