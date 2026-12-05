<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('makes a second connection wait on an uncommitted email, then reject it once committed', function () {
    $second = $this->impatientSecondConnection();
    $duplicate = User::factory()->raw(['email' => 'taken@example.test']);

    DB::beginTransaction();

    try {
        User::factory()->create(['email' => 'taken@example.test']);

        expect($this->sqlStateOf(fn () => $second->table('users')->insert($duplicate)))->toBe('55P03');

        DB::commit();

        expect($this->sqlStateOf(fn () => $second->table('users')->insert($duplicate)))->toBe('23505');
        expect(User::where('email', 'taken@example.test')->count())->toBe(1);
    } finally {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        DB::purge('second');
    }
});

it('lets a second connection reuse an email whose insert was rolled back', function () {
    $second = $this->impatientSecondConnection();
    $duplicate = User::factory()->raw(['email' => 'freed@example.test']);

    DB::beginTransaction();

    try {
        User::factory()->create(['email' => 'freed@example.test']);
        DB::rollBack();

        expect($this->sqlStateOf(fn () => $second->table('users')->insert($duplicate)))->toBeNull();
        expect(User::where('email', 'freed@example.test')->count())->toBe(1);
    } finally {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        DB::purge('second');
    }
});
