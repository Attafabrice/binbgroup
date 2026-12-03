<?php

return [
    'name'    => "BinB' group",
    'address' => env('COMPANY_ADDRESS', 'Cocody 2 Plateaux, Abidjan'),
    'phone'   => env('COMPANY_PHONE', '+225 27 22 42 99 80'),   // provisoire
    'email'   => env('COMPANY_EMAIL', 'direction@binbgroup.com'),
    'rccm'    => env('COMPANY_RCCM'),                            // vide = non affiché
    'ncc'     => env('COMPANY_NCC'),
    'logo' => 'assets/icons/favicon-192.webp',
    'quote_terms' => env('COMPANY_QUOTE_TERMS', 'Devis valable jusqu’à la date indiquée. Toute commande implique l’acceptation du présent devis.'),
];