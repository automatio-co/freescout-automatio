<?php

require_once __DIR__ . '/lib/autoload.php';

if (!app()->routesAreCached()) {
    require __DIR__ . '/Http/routes.php';
}
