<?php

use Illuminate\Foundation\Configuration\Middleware;

return Middleware::make()
    ->web(
        append: [
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ],
    );
