<?php

use Illuminate\Support\Carbon;

test('the app shows Bangladesh time and starts the day at Dhaka midnight', function () {
    expect(config('app.timezone'))->toBe('Asia/Dhaka');

    $this->travelTo(Carbon::parse('2026-12-05 19:30:00', 'UTC'));

    expect(now()->format('Y-m-d H:i'))->toBe('2026-12-06 01:30')
        ->and(today()->toDateString())->toBe('2026-12-06');
});
