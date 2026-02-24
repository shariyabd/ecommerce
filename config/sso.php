<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SSO Auth Server Configuration
    |--------------------------------------------------------------------------
    |
    | These values define the connection to the central OAuth2 authorization
    | server. The client_id and client_secret are obtained by registering
    | this application on the auth server.
    |
    */

    'host' => env('SSO_HOST', 'http://localhost:8000'),

    'client_id' => env('SSO_CLIENT_ID'),

    'client_secret' => env('SSO_CLIENT_SECRET'),

    'callback_url' => env('SSO_CALLBACK_URL', 'http://127.0.0.1:8001/auth/callback'),

    /*
    |--------------------------------------------------------------------------
    | SSO Endpoints
    |--------------------------------------------------------------------------
    |
    | These are derived from the auth server's Passport routes.
    | Override only if the auth server uses non-standard paths.
    |
    */

    'authorize_url' => env('SSO_HOST', 'http://127.0.0.1:8000') . '/oauth/authorize',

    'token_url' => env('SSO_HOST', 'http://127.0.0.1:8000') . '/oauth/token',

    'user_url' => env('SSO_HOST', 'http://127.0.0.1:8000') . '/api/user',

    'logout_url' => env('SSO_HOST', 'http://127.0.0.1:8000') . '/logout',

    /*
    |--------------------------------------------------------------------------
    | SSO Scopes
    |--------------------------------------------------------------------------
    */

    'scopes' => env('SSO_SCOPES', 'user-read user-email'),

];