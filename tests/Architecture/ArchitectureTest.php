<?php

use App\Http\Controllers\Controller;

arch()->preset()->php();
arch()->preset()->security();
arch()->preset()->laravel();

arch('controllers extend the base controller')
    ->expect('App\Http\Controllers')
    ->classes()
    ->toExtend(Controller::class);

arch('concerns are traits')
    ->expect('App\Concerns')
    ->toBeTraits();

arch('models do not use facades')
    ->expect('App\Models')
    ->not->toUse('Illuminate\Support\Facades');

arch('the DB facade is only used in service providers')
    ->expect('Illuminate\Support\Facades\DB')
    ->toOnlyBeUsedIn('App\Providers');

arch('the application does not depend on the test code')
    ->expect('App')
    ->not->toUse('Tests');
