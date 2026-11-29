<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Comma separated list of proxy IPs, or "*" to trust all proxies. Only set
    | this when the application runs behind a trusted reverse proxy / load
    | balancer that terminates TLS.
    |
    */

    'trusted' => env('TRUSTED_PROXIES'),

];
