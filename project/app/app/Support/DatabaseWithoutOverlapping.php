<?php

namespace App\Support;

class DatabaseWithoutOverlapping extends RedisWithoutOverlapping
{
    protected string $store = 'database';
}
