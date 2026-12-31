<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureImpersonating;
use App\Http\Middleware\EnsureSuperadmin;
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

beforeEach(function () {
    $this->root = User::factory()->superadmin()->create(['name' => 'Hidden Provider', 'email' => 'root@provider.test']);
});

/**
 * Forget the resolved user, as a new HTTP request would.
 */
function nextRequest(): void
{
    app('auth')->forgetGuards();
}

it('does not exist for guests', function (string $method, string $url) {
    $this->call($method, $url)->assertNotFound();
})->with([
    ['GET', '/admin/system'],
    ['POST', '/admin/system'],
    ['GET', '/admin/system/anything'],
    ['GET', '/admin/system/login-as/1'],
    ['POST', '/admin/system/login-as/1'],
    ['GET', '/admin/system/leave'],
    ['POST', '/admin/system/leave'],
]);

it('does not exist for other roles', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create());
    $target = User::factory()->create();

    $this->get('/admin/system')->assertNotFound();
    $this->post("/admin/system/login-as/{$target->id}")->assertNotFound();
    $this->post('/admin/system/leave')->assertNotFound();
})->with(['admin', 'onlineHead']);

it('opens for a superadmin and lists the accounts', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($this->root)->get('/admin/system')
        ->assertOk()
        ->assertSee($admin->email)
        ->assertSee('Login as');
});

it('is not linked from the admin panel', function () {
    $this->actingAs($this->root)->get('/admin')->assertDontSee('/admin/system', false);
});

it('signs in as another user and back again', function () {
    $admin = User::factory()->admin()->create(['password' => 'admin-secret-1']);

    $this->post('/admin/login', ['email' => 'root@provider.test', 'password' => 'password']);
    $this->get('/admin/system')->assertOk();
    nextRequest();

    $this->post("/admin/system/login-as/{$admin->id}")->assertRedirect(route('admin.dashboard'));
    nextRequest();

    $this->get('/admin')->assertOk()->assertSee('Back to Superadmin')->assertDontSee('root@provider.test');
    expect(auth()->id())->toBe($admin->id);
    nextRequest();

    $this->get('/admin/system')->assertNotFound();
    nextRequest();

    $this->post('/admin/system/leave')->assertRedirect(route('system.dashboard'));
    nextRequest();

    $this->get('/admin')->assertOk()->assertDontSee('Back to Superadmin');
    expect(auth()->id())->toBe($this->root->id)
        ->and($admin->fresh()->last_login_at)->toBeNull();
});

it('shows no way back to a user who signed in normally', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin')
        ->assertDontSee('Back to Superadmin');
});

it('cannot sign in as an inactive user or another superadmin', function (string $state) {
    $target = User::factory()->{$state}()->create();

    $this->actingAs($this->root)->post("/admin/system/login-as/{$target->id}")->assertNotFound();
})->with(['inactive', 'superadmin']);

it('signs out instead of returning if the superadmin was deactivated meanwhile', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($this->root)->post("/admin/system/login-as/{$admin->id}");
    $this->root->forceFill(['is_active' => false])->save();

    $this->post('/admin/system/leave')->assertRedirect(route('login'));
    $this->assertGuest();
});

it('refuses outsiders before the CSRF check could answer 419', function () {
    // CSRF is switched off in tests, so check the order the middleware runs in.
    // Resolving the kernel registers the middleware aliases and priority.
    app(Kernel::class);
    $router = app('router');

    foreach ($router->getRoutes() as $route) {
        if (! str_starts_with($route->uri(), 'admin/system')) {
            continue;
        }

        $stack = $router->gatherRouteMiddleware($route);
        $guard = array_values(array_intersect($stack, [EnsureSuperadmin::class, EnsureImpersonating::class]));

        expect($guard)->not->toBeEmpty($route->uri())
            ->and(array_search($guard[0], $stack, true))
            ->toBeLessThan(array_search(PreventRequestForgery::class, $stack, true), $route->uri());
    }
});
