<?php
/**
 * Parallelogram Cache per environment. Pages are cached in production only.
 * Turn on edgeCaching when Cloudflare caches the site's HTML.
 */

return [
    '*' => [],
    'dev' => ['enabled' => false],
    'staging' => ['enabled' => false],
    'production' => ['enabled' => true],
];
