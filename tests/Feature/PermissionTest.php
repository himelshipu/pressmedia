<?php

declare(strict_types=1);

use App\Enums\Permission;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

/**
 * The permission table of the project plan (section 3), written out in full.
 */
dataset('permission matrix', function () {
    $everyone = ['admin', 'online_head', 'sub_editor'];
    $editors = ['admin', 'online_head'];

    $matrix = [
        'news.view' => $everyone,
        'news.write' => $everyone,
        'news.publish' => $everyone,
        'news.delete' => $editors,
        'media.upload' => $everyone,
        'photocards.create' => $everyone,
        'live-updates.create' => $everyone,
        'homepage.pin' => $everyone,
        'homepage.manage' => $editors,
        'categories.manage' => $editors,
        'events.manage' => $editors,
        'reporters.manage' => $editors,
        'push.send' => $editors,
        'analytics.view' => $editors,
        'ads.manage' => ['admin'],
        'settings.manage' => ['admin'],
        'menus.manage' => ['admin'],
        'system.access' => [],
    ];

    foreach ($matrix as $permission => $roles) {
        yield $permission => [$permission, $roles];
    }
});

it('grants each permission to exactly the planned roles', function (string $permission, array $allowed) {
    foreach (Role::cases() as $role) {
        $user = User::factory()->role($role)->make();
        $expected = $role === Role::Superadmin || in_array($role->value, $allowed, true);

        expect(Gate::forUser($user)->allows($permission))->toBe($expected, "{$role->value}: {$permission}");
    }
})->with('permission matrix');

it('covers every permission in the matrix test', function () {
    expect(Permission::cases())->toHaveCount(18);
});

it('lets each role manage only the roles below its reach', function () {
    $admin = User::factory()->admin()->create();
    $head = User::factory()->onlineHead()->create();
    $editor = User::factory()->create();

    expect($admin->can('create', [User::class, Role::Admin]))->toBeTrue()
        ->and($admin->can('create', [User::class, Role::Superadmin]))->toBeFalse()
        ->and($admin->can('update', $head))->toBeTrue()
        ->and($head->can('create', [User::class, Role::SubEditor]))->toBeTrue()
        ->and($head->can('create', [User::class, Role::Admin]))->toBeFalse()
        ->and($head->can('create', [User::class, Role::OnlineHead]))->toBeFalse()
        ->and($head->can('update', $admin))->toBeFalse()
        ->and($head->can('update', $editor))->toBeTrue()
        ->and($editor->can('viewAny', User::class))->toBeFalse()
        ->and($admin->can('toggle', $admin))->toBeFalse();
});

describe('hidden superadmin', function () {
    beforeEach(function () {
        $this->root = User::factory()->superadmin()->create(['email' => 'root@provider.test']);
        $this->admin = User::factory()->admin()->create();
    });

    it('is absent from every user query for other roles', function (string $state) {
        $this->actingAs(User::factory()->{$state}()->create());

        expect(User::query()->pluck('email'))->not->toContain('root@provider.test')
            ->and(User::query()->where('role', Role::Superadmin)->exists())->toBeFalse()
            ->and(User::query()->find($this->root->id))->toBeNull()
            ->and(User::query()->where('email', 'root@provider.test')->first())->toBeNull();
    })->with(['admin', 'onlineHead']);

    it('is not counted', function () {
        $this->actingAs($this->admin);

        expect(User::query()->count())->toBe(1);
    });

    it('is hidden from guests and background work', function () {
        expect(User::query()->pluck('id')->all())->toBe([$this->admin->id]);
    });

    it('is visible to a superadmin', function () {
        $this->actingAs($this->root);

        expect(User::query()->count())->toBe(2);
    });

    it('can still sign in and stay signed in', function () {
        $this->post('/admin/login', ['email' => 'root@provider.test', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        auth()->forgetGuards();

        $this->get('/admin')->assertOk();
        expect(auth()->id())->toBe($this->root->id);
    });
});
