<?php

namespace Tests\Concurrency\Concerns;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;

trait UsesSecondConnection
{
    /** A second, independent connection, to see what is really committed. */
    protected function secondConnection(): ConnectionInterface
    {
        config(['database.connections.second' => config('database.connections.'.config('database.default'))]);
        DB::purge('second');

        return DB::connection('second');
    }
}
