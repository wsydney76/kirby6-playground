<?php


// Environment as set in .env file
$isDev = $_SERVER['ENVIRONMENT'] === 'dev';
$isProd = $_SERVER['ENVIRONMENT'] === 'production';

$contentSalt = $_SERVER['KIRBY_CONTENT_SALT'] ?? '';
$cookieKey = $_SERVER['KIRBY_COOKIE_KEY'] ?? '';

if ($contentSalt === '' || $cookieKey === '') {
    throw new RuntimeException('Set KIRBY_CONTENT_SALT and KIRBY_COOKIE_KEY in .env.');
}

return [
    'content.salt' => $contentSalt,
    'cookie.key' => $cookieKey,

    // Enable debug mode in dev environment
    'debug' => $isDev,

    'routes' => [
        [
            'pattern' => 'admin',
            'action' => function () {
                return Kirby\Cms\Response::redirect('panel');
            },
        ],
    ],

//    Enable page cache in production
//    'cache' => [
//        'pages' => [
//            'active' => $isProd,
//            'ignore' => function($page) {
//                return $page->title()->value() === 'Do not cache me';
//            }
//        ]
//    ],


    // Enable multi-language support
    // 'languages' => true,
    // 'languages.detect' => true,

    // Enable panel css customization
    'panel.css' => [
        'assets/css/custom-panel.css',
        'assets/css/custom-blocks.css'
    ],

    // Create thumbs in webp format
    'thumbs' => [
        'format' => 'webp',
    ],

    // pull in custom config
    'custom' => require __DIR__ . '/custom.php',

];

