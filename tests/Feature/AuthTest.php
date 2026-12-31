<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('shows the login page in English', function () {
    $this->get('/admin/login')->assertOk()->assertSee('lang="en"', false);
});

it('signs in an active user and records the time', function () {
    $user = User::factory()->create();

    $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->last_login_at)->not->toBeNull();
});

it('lets every role sign in', function (string $state) {
    $user = User::factory()->{$state}()->create();

    $this->post('/admin/login', ['email' => $user->email, 'password' => 'password']);

    $this->assertAuthenticatedAs($user);
})->with(['superadmin', 'admin', 'onlineHead']);

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('blocks an inactive user with the same message as a wrong password', function () {
    $user = User::factory()->inactive()->create();

    $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email' => __('auth.failed', locale: 'en')]);

    $this->assertGuest();
});

it('signs out a user who is deactivated during a session', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $user->forceFill(['is_active' => false])->save();

    $this->get('/admin')->assertRedirect(route('login'));
    $this->assertGuest();
});

it('limits repeated failed attempts', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong']);
    }

    $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('signs out', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('sends guests to the login page', function () {
    $this->get('/admin')->assertRedirect(route('login'));
});

it('has no registration', function (string $url) {
    $this->get($url)->assertNotFound();
    $this->post($url)->assertNotFound();
})->with(['/register', '/admin/register']);

it('emails a reset link to an active account only', function () {
    Notification::fake();
    $active = User::factory()->create();
    $inactive = User::factory()->inactive()->create();

    foreach ([$active->email, $inactive->email, 'nobody@example.com'] as $email) {
        $this->post('/admin/forgot-password', ['email' => $email])
            ->assertSessionHas('status', __('passwords.sent', locale: 'en'));
    }

    Notification::assertSentTo($active, ResetPassword::class);
    Notification::assertNotSentTo($inactive, ResetPassword::class);
});

it('changes the password with a valid reset token', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $this->get("/admin/reset-password/{$token}")->assertOk();
    $this->post('/admin/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-secret-1',
        'password_confirmation' => 'new-secret-1',
    ])->assertRedirect(route('login'));

    expect(Hash::check('new-secret-1', $user->fresh()->password))->toBeTrue();
});

it('refuses an invalid reset token', function () {
    $user = User::factory()->create();

    $this->post('/admin/reset-password', [
        'token' => 'nope',
        'email' => $user->email,
        'password' => 'new-secret-1',
        'password_confirmation' => 'new-secret-1',
    ])->assertSessionHasErrors('email');
});
