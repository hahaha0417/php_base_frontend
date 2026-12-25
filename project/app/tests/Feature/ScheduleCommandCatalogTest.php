<?php

namespace Tests\Feature;

use App\Support\ScheduleCommandCatalog;
use Tests\TestCase;

class ScheduleCommandCatalogTest extends TestCase
{
    public function test_parameters_are_passed_as_single_arguments(): void
    {
        $arguments = ScheduleCommandCatalog::arguments('php artisan about', ['only' => 'Environment; echo unexpected']);

        $this->assertSame([PHP_BINARY, base_path('artisan'), 'about', '--only=Environment; echo unexpected'], $arguments);
    }

    public function test_unknown_or_invalid_parameters_are_rejected(): void
    {
        $this->assertNull(ScheduleCommandCatalog::arguments('php artisan queue:prune-batches', ['hours' => '-1']));
        $this->assertNull(ScheduleCommandCatalog::arguments('php artisan about', ['unknown' => 'value']));
        $this->assertNull(ScheduleCommandCatalog::arguments('php artisan missing', []));
    }
}
