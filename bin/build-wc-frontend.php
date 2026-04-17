<?php

declare(strict_types=1);

/**
 * Ejecuta npm install + npm run build en vendor/jpdiaz/wc-frontend y copia dist/ a public/wc-frontend.
 *
 * Uso: php bin/build-wc-frontend.php
 * O:   composer wc-frontend:build
 */

use Symfony\Component\Filesystem\Filesystem;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
$packageDir = $root . '/vendor/jpdiaz/wc-frontend';
$distDir = $packageDir . '/dist';
$publicDir = $root . '/public/wc-frontend';

if (!is_dir($packageDir)) {
    fwrite(STDERR, "No existe vendor/jpdiaz/wc-frontend. Ejecuta: composer install o composer update jpdiaz/wc-frontend\n");
    exit(1);
}

$npm = PHP_OS_FAMILY === 'Windows' ? 'npm.cmd' : 'npm';

$run = static function (string $cwd, array $command): void {
    $process = proc_open(
        $command,
        [0 => STDIN, 1 => STDOUT, 2 => STDERR],
        $pipes,
        $cwd
    );

    if (!\is_resource($process)) {
        fwrite(STDERR, "No se pudo iniciar el proceso.\n");
        exit(1);
    }

    $exitCode = proc_close($process);

    if (0 !== $exitCode) {
        exit($exitCode);
    }
};

$run($packageDir, [$npm, 'install']);
$run($packageDir, [$npm, 'run', 'build']);

if (!is_dir($distDir)) {
    fwrite(STDERR, "No se generó dist/ tras npm run build.\n");
    exit(1);
}

$fs = new Filesystem();

if ($fs->exists($publicDir)) {
    $fs->remove($publicDir);
}

$fs->mirror($distDir, $publicDir);

echo "wc-frontend: build copiado a public/wc-frontend\n";
