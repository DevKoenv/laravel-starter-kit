<?php

namespace Tests\Concurrency\Concerns;

use Closure;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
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

    /** The second connection, set to give up quickly instead of waiting on a lock held by the test. */
    protected function impatientSecondConnection(): ConnectionInterface
    {
        $second = $this->secondConnection();
        $second->statement("SET lock_timeout = '250ms'");

        return $second;
    }

    /** The SQLSTATE of the query error the callback causes, or null when it does not fail. */
    protected function sqlStateOf(Closure $callback): ?string
    {
        try {
            $callback();
        } catch (QueryException $e) {
            return $e->getPrevious()?->getCode() ?: $e->getCode();
        }

        return null;
    }
}
