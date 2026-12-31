<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\SettingsChanged;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Read and write through setting() or App\Support\Settings, which cache.
 *
 * @property string $key
 * @property mixed $value
 * @property bool $is_system
 */
#[Fillable(['key', 'value', 'is_system'])]
class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    /**
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'saved' => SettingsChanged::class,
        'deleted' => SettingsChanged::class,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'json',
            'is_system' => 'boolean',
        ];
    }
}
