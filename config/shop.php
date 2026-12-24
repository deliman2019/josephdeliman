<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Shop details
    |--------------------------------------------------------------------------
    |
    | Shown in the header, footer and order confirmation.
    |
    */

    'contact_phone' => env('SHOP_CONTACT_PHONE', '0917 000 0000'),

    'contact_email' => env('SHOP_CONTACT_EMAIL', 'hello@jpeps.ph'),

    'gcash_number' => env('SHOP_GCASH_NUMBER', '0917 000 0000'),

    /*
    | Where new-order alerts are emailed (defaults to the admin's email).
    */

    'notify_email' => env('SHOP_NOTIFY_EMAIL', env('ADMIN_EMAIL')),

    /*
    |--------------------------------------------------------------------------
    | Lab reports (certificates of analysis)
    |--------------------------------------------------------------------------
    |
    | Images live in public/images/coa. Reports with a `verify_key` can be
    | checked by customers at janoshik.com/verify. The first three are shown
    | in the home page hero.
    |
    */

    'lab_reports' => [
        ['product' => 'Tirzepatide 15', 'lab' => 'Janoshik', 'purity' => '99.708%', 'content' => '16.25 mg', 'image' => 'tirzepatide-15-janoshik.jpg', 'verify_key' => 'YARGXM1TR9DE'],
        ['product' => 'Tirzepatide 30', 'lab' => 'Janoshik', 'purity' => '99.948%', 'content' => '31.92 mg', 'image' => 'tirzepatide-30-janoshik.jpg', 'verify_key' => 'Q3UERDB7AQR5'],
        ['product' => 'Retatrutide 20mg', 'lab' => 'Peptiloom', 'purity' => '99.63%', 'content' => '21.38 mg', 'image' => 'retatrutide-20mg-peptiloom.jpg'],
        ['product' => 'Tirzepatide 15mg', 'lab' => 'Peptiloom', 'purity' => '99.76%', 'content' => '15.48 mg', 'image' => 'tirzepatide-15mg-peptiloom.jpg'],
        ['product' => 'Tirzepatide 20mg', 'lab' => 'Peptiloom', 'purity' => '99.80%', 'content' => '20.77 mg', 'image' => 'tirzepatide-20mg-peptiloom.jpg'],
        ['product' => 'GLP-2T 10mg', 'lab' => 'Peptiloom', 'purity' => '99.76%', 'content' => '10.54 mg', 'image' => 'glp-2t-10mg-peptiloom.jpg'],
        ['product' => 'GLP-2T 30mg', 'lab' => 'Peptiloom', 'purity' => '99.70%', 'content' => '32.90 mg', 'image' => 'glp-2t-30mg-peptiloom.jpg'],
        ['product' => 'GLP-2T 60mg', 'lab' => 'Peptiloom', 'purity' => '99.54%', 'content' => '60.12 mg', 'image' => 'glp-2t-60mg-peptiloom.jpg'],
        ['product' => 'GLP-3R 10mg', 'lab' => 'Peptiloom', 'purity' => '99.65%', 'content' => '10.32 mg', 'image' => 'glp-3r-10mg-peptiloom.jpg'],
        ['product' => 'GLP-3R 15mg', 'lab' => 'Peptiloom', 'purity' => '99.65%', 'content' => '15.48 mg', 'image' => 'glp-3r-15mg-peptiloom.jpg'],
        ['product' => 'GLP-3R 30mg', 'lab' => 'Peptiloom', 'purity' => '99.71%', 'content' => '30.96 mg', 'image' => 'glp-3r-30mg-peptiloom.jpg'],
        ['product' => 'KPV 10mg', 'lab' => 'Peptiloom', 'purity' => '99.74%', 'content' => '10.61 mg', 'image' => 'kpv-10mg-peptiloom.jpg'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin account
    |--------------------------------------------------------------------------
    |
    | `php artisan db:seed` creates (or updates) this admin, who signs in at /admin.
    |
    */

    'admin_email' => env('ADMIN_EMAIL'),

    'admin_password' => env('ADMIN_PASSWORD'),

];
