<?php

declare(strict_types=1);

use App\Services\SendSlotAllocator;

test('send slot allocator calculates delay and pushes back', function () {
    $allocator = new SendSlotAllocator;

    // First allocation
    $delay1 = $allocator->allocate('dm', '1784140001', 600);
    expect($delay1)->toBeGreaterThanOrEqual(0);

    // Pushback 60 seconds
    $allocator->pushBack('dm', '1784140001', 60);

    $delay2 = $allocator->allocate('dm', '1784140001', 600);
    expect($delay2)->toBeGreaterThanOrEqual(50);
});
