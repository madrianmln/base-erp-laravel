<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Coding Standards Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration file defines the coding standards for the application.
    | It enforces camelCase naming conventions for variables and functions.
    |
    */

    'naming_conventions' => [
        'variables' => 'camelCase',
        'functions' => 'camelCase',
        'methods' => 'camelCase',
        'properties' => 'camelCase',
        'parameters' => 'camelCase',
    ],

    'examples' => [
        'variables' => [
            'correct' => ['userName', 'isActive', 'createdAt', 'userEmail'],
            'incorrect' => ['user_name', 'is_active', 'created_at', 'user_email'],
        ],
        'functions' => [
            'correct' => ['getUserName', 'isUserActive', 'createNewUser', 'updateUserProfile'],
            'incorrect' => ['get_user_name', 'is_user_active', 'create_new_user', 'update_user_profile'],
        ],
    ],
];
