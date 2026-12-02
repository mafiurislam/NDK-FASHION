<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\PackageManifest;

class ComposerScripts
{
    /**
     * Rebuild Laravel's cached package manifest in-process without relying on proc_open.
     */
    public static function discoverPackages(Event $event): void
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        $autoloadPath = $vendorDir.'/autoload.php';

        if (is_file($autoloadPath)) {
            require_once $autoloadPath;
        }

        $basePath = getcwd() ?: dirname($vendorDir);
        $laravel = new Application($basePath);
        $manifestPath = $laravel->getCachedPackagesPath();
        $cacheDir = dirname($manifestPath);

        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }

        if (! is_writable($cacheDir)) {
            return;
        }

        $manifest = new PackageManifest(
            new Filesystem,
            $basePath,
            $manifestPath,
        );

        $manifest->build();
    }
}
