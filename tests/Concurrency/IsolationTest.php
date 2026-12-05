<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('hides an uncommitted row from a second connection', function () {
    $second = $this->secondConnection();

    DB::beginTransaction();

    try {
        User::factory()->create(['email' => 'inside@example.test']);

        expect($second->table('users')->where('email', 'inside@example.test')->exists())->toBeFalse();
    } finally {
        DB::rollBack();
        DB::purge('second');
    }
});
