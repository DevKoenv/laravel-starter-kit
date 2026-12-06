<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\ServiceProvider;

arch()->preset()->php();
arch()->preset()->security();
arch()->preset()->laravel();

arch('no debugging helpers are left in the code')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r', 'die', 'exit'])
    ->not->toBeUsed();

arch('env() is only used in config files')
    ->expect('env')
    ->not->toBeUsedIn('App');

arch('controllers extend the base controller and end in Controller')
    ->expect('App\Http\Controllers')
    ->toHaveSuffix('Controller')
    ->and('App\Http\Controllers')->classes->toExtend('App\Http\Controllers\Controller');

arch('form requests extend FormRequest and end in Request')
    ->expect('App\Http\Requests')
    ->toHaveSuffix('Request')
    ->toExtend(FormRequest::class);

arch('form requests define their rules')
    ->expect('App\Http\Requests')
    ->toHaveMethod('rules');

arch('middleware has a handle method')
    ->expect('App\Http\Middleware')
    ->toHaveMethod('handle');

arch('concerns are traits')
    ->expect('App\Concerns')
    ->toBeTraits();

arch('models extend Eloquent and stay out of the HTTP layer')
    ->expect('App\Models')
    ->toExtend(Model::class)
    ->not->toUse('App\Http');

arch('models do not use facades')
    ->expect('App\Models')
    ->not->toUse('Illuminate\Support\Facades');

arch('the DB facade is only used in service providers')
    ->expect('Illuminate\Support\Facades\DB')
    ->toOnlyBeUsedIn('App\Providers');

arch('actions and concerns do not depend on the HTTP layer')
    ->expect(['App\Actions', 'App\Concerns'])
    ->not->toUse('App\Http');

arch('providers extend ServiceProvider, end in ServiceProvider and define register and boot')
    ->expect('App\Providers')
    ->toExtend(ServiceProvider::class)
    ->toHaveMethods(['register', 'boot'])
    ->toHaveSuffix('ServiceProvider');

arch('the application does not depend on the test code')
    ->expect('App')
    ->not->toUse('Tests');
