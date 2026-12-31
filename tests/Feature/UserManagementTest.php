<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Support\Facades\Hash;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function userData(array $overrides = []): array
{
    return [
        'name' => 'New Person',
        'email' => 'new@example.com',
        'password' => 'secret-pass-1',
        'password_confirmation' => 'secret-pass-1',
        'role' => 'sub_editor',
        'is_active' => '1',
        ...$overrides,
    ];
}

it('lets an admin create every role', function (string $role) {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/users', userData(['role' => $role]))
        ->assertRedirect(route('admin.users.index'));

    $user = User::query()->where('email', 'new@example.com')->firstOrFail();
    expect($user->role->value)->toBe($role)
        ->and(Hash::check('secret-pass-1', $user->password))->toBeTrue();
})->with(['admin', 'online_head', 'sub_editor']);

it('never lets an admin create or promote to superadmin', function () {
    $this->actingAs(User::factory()->admin()->create());
    $target = User::factory()->create();

    $this->post('/admin/users', userData(['role' => 'superadmin']))->assertSessionHasErrors('role');
    $this->put("/admin/users/{$target->id}", userData(['role' => 'superadmin']))->assertSessionHasErrors('role');
});

it('lets an online head manage sub-editors only', function () {
    $head = User::factory()->onlineHead()->create();
    $admin = User::factory()->admin()->create(['name' => 'The Boss']);
    $sub = User::factory()->create(['name' => 'The Writer']);
    $this->actingAs($head);

    $this->post('/admin/users', userData(['role' => 'admin']))->assertSessionHasErrors('role');
    $this->post('/admin/users', userData())->assertSessionHasNoErrors();
    $this->get('/admin/users')->assertSee('The Writer')->assertDontSee($admin->email);

    $this->get("/admin/users/{$admin->id}/edit")->assertForbidden();
    $this->put("/admin/users/{$admin->id}", userData(['email' => 'x@example.com']))->assertForbidden();
    $this->put("/admin/users/{$sub->id}", userData(['email' => $sub->email, 'role' => 'online_head']))
        ->assertSessionHasErrors('role');
    $this->put("/admin/users/{$head->id}", userData())->assertForbidden();
});

it('is closed to sub-editors', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin/users')->assertForbidden();
    $this->post('/admin/users', userData())->assertForbidden();
});

it('keeps the password when it is left empty', function () {
    $target = User::factory()->create();
    $hash = $target->password;

    $this->actingAs(User::factory()->admin()->create())
        ->put("/admin/users/{$target->id}", userData(['password' => '', 'password_confirmation' => '', 'name' => 'Renamed']))
        ->assertSessionHasNoErrors();

    expect($target->fresh()->password)->toBe($hash)
        ->and($target->fresh()->name)->toBe('Renamed');
});

it('switches an account off and signs it out of remembered sessions', function () {
    $target = User::factory()->create();
    $token = $target->remember_token;

    $this->actingAs(User::factory()->admin()->create())
        ->put("/admin/users/{$target->id}", userData(['email' => $target->email, 'is_active' => '0']))
        ->assertSessionHasNoErrors();

    expect($target->fresh()->is_active)->toBeFalse()
        ->and($target->fresh()->remember_token)->not->toBe($token);
});

it('does not let people change their own role or switch themselves off', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put("/admin/users/{$admin->id}", userData(['email' => $admin->email, 'role' => 'sub_editor', 'is_active' => '0']))
        ->assertSessionHasNoErrors();

    expect($admin->fresh()->role)->toBe(Role::Admin)
        ->and($admin->fresh()->is_active)->toBeTrue();

    // Still signed in after changing their own password.
    $this->get('/admin/users')->assertOk();
});

describe('user limit', function () {
    beforeEach(function () {
        User::factory()->superadmin()->create();
        $this->actingAs(User::factory()->admin()->create());
        app(Settings::class)->set('user_limit', 2);
    });

    it('stops at the limit, not counting the superadmin or inactive accounts', function () {
        User::factory()->inactive()->create();

        $this->post('/admin/users', userData())->assertSessionHasNoErrors();
        $this->post('/admin/users', userData(['email' => 'third@example.com']))->assertSessionHasErrors('limit');
        $this->get('/admin/users')->assertSee('2 of 2')->assertDontSee(route('admin.users.create'));
    });

    it('also applies when switching an account back on', function () {
        User::factory()->create();
        $off = User::factory()->inactive()->create();

        $this->put("/admin/users/{$off->id}", userData(['email' => $off->email]))->assertSessionHasErrors('limit');
        expect($off->fresh()->is_active)->toBeFalse();
    });

    it('still allows editing and adding switched-off accounts', function () {
        $sub = User::factory()->create();

        $this->put("/admin/users/{$sub->id}", userData(['email' => $sub->email]))->assertSessionHasNoErrors();
        $this->post('/admin/users', userData(['is_active' => '0']))->assertSessionHasNoErrors();
    });
});
