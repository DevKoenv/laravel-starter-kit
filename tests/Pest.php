<?php

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concurrency\Concerns\UsesSecondConnection;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in(__DIR__.'/Feature', __DIR__.'/Integration');

pest()->extend(TestCase::class)->in(__DIR__.'/Architecture', __DIR__.'/Unit');

pest()->extend(TestCase::class)
    ->use(DatabaseTruncation::class, UsesSecondConnection::class)
    ->in(__DIR__.'/Concurrency');

pest()->afterEach(function () {
    $this->truncateDatabaseTables();
})->in(__DIR__.'/Concurrency');
