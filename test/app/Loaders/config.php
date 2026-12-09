<?php

// Conventional locations inside a module, relative to the module folder
return [
    // Where Composer installs the module packages (pull/*), relative to the project
    'packages' => 'vendor/pull',

    // Route files. Each file declares its own prefix and middleware (tenancy, auth).
    'routes' => [
        'Routes/',
    ],

    // Glob patterns for files that may declare an Eloquent model
    'models' => [
        '*.php',        // [Module]/Model.php
        'Models/*.php', // [Module]/Models/Model.php
    ],

    // Directories with the module's migrations (run in each tenant database)
    'migrations' => [
        'Database/Migrations',
    ],
];
