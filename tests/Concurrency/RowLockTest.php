<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('blocks a second connection from updating a row that is locked for update', function () {
    $user = User::factory()->create(['name' => 'Original']);
    $second = $this->impatientSecondConnection();

    DB::beginTransaction();

    try {
        User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

        expect($this->sqlStateOf(fn () => $second->table('users')->where('id', $user->id)->update(['name' => 'Second'])))->toBe('55P03');

        DB::commit();

        expect($second->table('users')->where('id', $user->id)->update(['name' => 'Second']))->toBe(1);
        expect($user->fresh()->name)->toBe('Second');
    } finally {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        DB::purge('second');
    }
});

it('does not block a second connection from reading a locked row', function () {
    $user = User::factory()->create(['name' => 'Original']);
    $second = $this->impatientSecondConnection();

    DB::beginTransaction();

    try {
        User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

        expect($second->table('users')->where('id', $user->id)->value('name'))->toBe('Original');
    } finally {
        DB::rollBack();
        DB::purge('second');
    }
});
