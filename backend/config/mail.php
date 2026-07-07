<?php

declare(strict_types=1);

return [
    'driver'       => env('MAIL_DRIVER', 'smtp'),
    'host'         => env('MAIL_HOST', 'smtp.mailtrap.io'),
    'port'         => (int) env('MAIL_PORT', 2525),
    'username'     => env('MAIL_USERNAME'),
    'password'     => env('MAIL_PASSWORD'),
    'encryption'   => env('MAIL_ENCRYPTION', 'tls'),
    'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@smartshop.com'),
    'from_name'    => env('MAIL_FROM_NAME', 'SmartShop'),
];
