<?php

return [
    'session_user' => env('SESSION_USER_KEY', 'nsc_user_id'),
    'session_admin' => env('SESSION_ADMIN_KEY', 'nsc_admin_id'),
    'password_algo' => PASSWORD_BCRYPT,
    'password_options' => [
        'cost' => (int)env('BCRYPT_COST', 12),
    ],
];
