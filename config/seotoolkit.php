<?php

return [
    'crawler' => [
        'timeout' => (int) env('SEO_CRAWL_TIMEOUT', 10),
        'max_bytes' => (int) env('SEO_CRAWL_MAX_BYTES', 1048576),
        'max_pages' => (int) env('SEO_CRAWL_MAX_PAGES', 25),
        'user_agent' => env('SEO_CRAWLER_USER_AGENT', 'SEOToolkitBot/1.0 (+technical SEO audit)'),
    ],
    'providers' => [
        'pagespeed_api_key' => env('PAGESPEED_API_KEY'),
        'keyword_provider' => env('SEO_KEYWORD_PROVIDER'),
        'keyword_api_key' => env('SEO_KEYWORD_API_KEY'),
        'backlink_provider' => env('SEO_BACKLINK_PROVIDER'),
        'backlink_api_key' => env('SEO_BACKLINK_API_KEY'),
        'serp_provider' => env('SEO_SERP_PROVIDER'),
        'serp_api_key' => env('SEO_SERP_API_KEY'),
    ],
];
