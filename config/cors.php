<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    
    'allowed_origins' => [
        'https://fe-event-management-system-pi.vercel.app',  // fe-attendee and fe-organazation
    ],
    
    'allowed_methods' => ['*'],
    'allowed_headers' => ['*'],
    'supports_credentials' => true, 
];
