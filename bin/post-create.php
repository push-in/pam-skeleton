<?php

declare(strict_types=1);

// Runs once, at the end of `composer create-project pushinbr/pam-skeleton`.
// Composer does not warn that the root package of create-project is abandoned,
// so say it here, and keep the "abandoned" flag of this starter out of the new
// application's composer.json. The script then removes itself.

$root = dirname(__DIR__);
$file = $root . '/composer.json';

fwrite(STDERR, PHP_EOL
    . 'pushinbr/pam-skeleton is retired. Start new APIs with:' . PHP_EOL
    . '  pam init my-api --template api' . PHP_EOL
    . '  (or pam composer create-project pushinbr/nimbus-skeleton my-api)' . PHP_EOL
    . PHP_EOL);

$json = is_file($file) ? file_get_contents($file) : false;
$composer = $json === false ? null : json_decode($json, true);
if (!is_array($composer)) {
    exit(0);
}

unset($composer['abandoned'], $composer['scripts']['post-create-project-cmd']);
if (($composer['scripts'] ?? null) === []) {
    unset($composer['scripts']);
}

file_put_contents(
    $file,
    json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL,
);
@unlink(__FILE__);
