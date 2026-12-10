<?php

use App\Providers\AppServiceProvider;
use App\Providers\BladeServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\LogServiceProvider;
use App\Providers\RouteServiceProvider;
use App\Providers\TranscriptionServiceProvider;
use App\Providers\VideoServiceProvider;
use App\Providers\ViewServiceProvider;

return [
    AppServiceProvider::class,
    HorizonServiceProvider::class,
    ViewServiceProvider::class,
    BladeServiceProvider::class,
    LogServiceProvider::class,
    RouteServiceProvider::class,
    TranscriptionServiceProvider::class,
    VideoServiceProvider::class,
];
