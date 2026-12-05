<?php

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concurrency\Concerns\UsesSecondConnection;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in(__DIR__.'/Feature', __DIR__.'/Integration');

pest()->extend(TestCase::class)->in(__DIR__.'/Architecture', __DIR__.'/Unit');

pest()->extend(TestCase::class)
    ->use(DatabaseTruncation::class, UsesSecondConnection::class)
    ->in(__DIR__.'/Concurrency');

pest()->beforeEach(function () {
    Storage::fake('registry');
    Storage::fake('checkpoints');
})->in(__DIR__.'/Feature', __DIR__.'/Integration', __DIR__.'/Concurrency');
