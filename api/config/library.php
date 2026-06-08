<?php

return [
    'loan_duration_days' => (int) env('LOAN_DURATION_DAYS', 15),
    'renewal_days'       => (int) env('RENEWAL_DAYS', 10),
    'max_renewals'       => (int) env('MAX_RENEWALS', 3),
    'max_active_loans'   => (int) env('MAX_ACTIVE_LOANS', 1),
    'fine_per_day'       => (float) env('FINE_PER_DAY', 0),
    'mail_from'          => env('MAIL_FROM', 'library@example.com'),
    'app_name'           => env('APP_NAME', 'Library Management System'),
];
