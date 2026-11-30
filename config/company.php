<?php

return [
    'name'    => "BinB' group",
    'address' => env('COMPANY_ADDRESS', 'Cocody 2 Plateaux, Abidjan'),
    'phone'   => env('COMPANY_PHONE', '+225 00 00 00 00 00'),   // provisoire
    'email'   => env('COMPANY_EMAIL', 'contact@binbgroup.com'),
    'rccm'    => env('COMPANY_RCCM'),                            // vide = non affiché
    'ncc'     => env('COMPANY_NCC'),
    'logo'    => 'assets/icons/logo-pdf.png',
    'quote_terms' => env('COMPANY_QUOTE_TERMS', 'Devis valable jusqu’à la date indiquée. Toute commande implique l’acceptation du présent devis.'),
];