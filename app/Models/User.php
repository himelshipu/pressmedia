<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Role;
use App\Models\Scopes\HideSuperadminScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * Role and active state are deliberately not mass assignable.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property Role $role
 * @property bool $is_active
 * @property string|null $photo
 * @property Carbon|null $last_login_at
 */
#[Fillable(['name', 'email', 'password', 'photo'])]
#[Hidden(['password', 'remember_token'])]
#[ScopedBy(HideSuperadminScope::class)]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    public function isSuperadmin(): bool
    {
        return $this->role === Role::Superadmin;
    }

    /**
     * Stories this account published.
     *
     * @return HasMany<News, $this>
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    /**
     * @return HasManyThrough<DailyView, News, $this>
     */
    public function dailyViews(): HasManyThrough
    {
        return $this->hasManyThrough(DailyView::class, News::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
