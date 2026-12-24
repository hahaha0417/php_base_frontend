<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // HTTP tests bypass the shared configuration in public/app/index.php.
        \hahaha\config\application::Instance()->initial();
    }
}
