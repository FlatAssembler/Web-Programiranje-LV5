<?php
define("APP_NAME","Videoteka");
$documentRoot = str_replace(
    ['\\', '/'],
    DIRECTORY_SEPARATOR,
    $_SERVER['DOCUMENT_ROOT']
);

$projectPath = str_replace(
    ['\\', '/'],
    DIRECTORY_SEPARATOR,
    __DIR__
);

$relativePath = str_replace(
    $documentRoot,
    '',
    $projectPath
);

define(
    'APP_URL',
    str_replace(
        DIRECTORY_SEPARATOR,
        '/',
        str_replace('includes', '', $relativePath)
    )
);