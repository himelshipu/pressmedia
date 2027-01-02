<?php

declare(strict_types=1);

use App\Models\User;
use App\Support\Prayer\PrayerTimes;
use App\Support\Settings;
use Carbon\CarbonImmutable;

/** Minutes between a computed time and what is expected, on the same day. */
function minutesFrom(CarbonImmutable $time, string $expected): int
{
    return (int) abs($time->diffInMinutes($time->setTimeFromTimeString($expected)));
}

it('works out Dhaka times close to published ones', function (string $date, array $expected) {
    $times = PrayerTimes::at(CarbonImmutable::parse($date, 'Asia/Dhaka'), 23.8103, 90.4125);

    foreach ($expected as $prayer => $time) {
        expect(minutesFrom($times[$prayer], $time))->toBeLessThanOrEqual(3, "{$prayer} was {$times[$prayer]->format('H:i')}");
    }
})->with([
    'winter' => ['2027-01-02', ['fajr' => '05:21', 'sunrise' => '06:41', 'dhuhr' => '12:02', 'asr' => '15:46', 'maghrib' => '17:24', 'isha' => '18:44']],
    'summer' => ['2027-06-21', ['fajr' => '03:46', 'sunrise' => '05:12', 'dhuhr' => '12:00', 'asr' => '16:42', 'maghrib' => '18:48', 'isha' => '20:14']],
]);

it('shows the times of the chosen city only while the feature is on', function () {
    $this->get('/search')->assertDontSee('নামাজের সময়');

    app(Settings::class)->set('features', ['prayer_time' => true]);
    app(Settings::class)->set('prayer_city', 'sylhet');

    $this->get('/search')->assertSee('নামাজের সময়')->assertSee('সিলেট')->assertSee('ফজর');
});

it('lets the newsroom pick the city on the settings page', function () {
    app(Settings::class)->set('features', ['prayer_time' => true]);
    User::factory()->superadmin()->create(['name' => 'Hidden Root']);
    $this->actingAs(User::factory()->admin()->create());

    $this->get('/admin/settings')->assertSee('name="prayer_city"', false)->assertDontSee('Hidden Root');
    $this->put('/admin/settings', ['site_name' => 'Sample', 'menu' => [], 'prayer_city' => 'khulna'])->assertRedirect()->assertSessionHasNoErrors();
    $this->put('/admin/settings', ['site_name' => 'Sample', 'menu' => [], 'prayer_city' => 'london'])->assertSessionHasErrors('prayer_city');

    expect(PrayerTimes::city())->toBe('khulna');
});
