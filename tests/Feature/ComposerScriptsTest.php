<?php

namespace Tests\Feature;

use App\Support\ComposerScripts;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\PackageManifest;
use Tests\TestCase;

class ComposerScriptsTest extends TestCase
{
    public function test_post_autoload_dump_uses_proc_open_free_php_callbacks(): void
    {
        $composer = json_decode((string) file_get_contents(base_path('composer.json')), true, 512, JSON_THROW_ON_ERROR);
        $scripts = $composer['scripts']['post-autoload-dump'] ?? [];

        $this->assertContains('Illuminate\\Foundation\\ComposerScripts::postAutoloadDump', $scripts);
        $this->assertContains(ComposerScripts::class.'::discoverPackages', $scripts);

        foreach ($scripts as $script) {
            $this->assertStringNotContainsString('@php', $script);
            $this->assertStringNotContainsString('artisan', $script);
        }
    }

    public function test_package_manifest_can_be_rebuilt_in_process_without_shell_commands(): void
    {
        $basePath = base_path();
        $tempManifest = storage_path('framework/testing/packages-manifest-test.php');

        if (is_file($tempManifest)) {
            @unlink($tempManifest);
        }

        if (! is_dir(dirname($tempManifest))) {
            @mkdir(dirname($tempManifest), 0775, true);
        }

        $manifest = new PackageManifest(new Filesystem, $basePath, $tempManifest);
        $manifest->build();

        $this->assertFileExists($tempManifest);

        $discovered = require $tempManifest;
        $this->assertIsArray($discovered);
        $this->assertArrayHasKey('laravel/tinker', $discovered);

        @unlink($tempManifest);

        $laravel = new Application($basePath);
        $this->assertTrue(is_callable([ComposerScripts::class, 'discoverPackages']));
        $this->assertNotEmpty($laravel->getCachedPackagesPath());
    }
}
