<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;

class ComposerScripts
{
    public static function discoverPackages(Event $event): void
    {
        $basePath = dirname(__DIR__, 2);

        (new PackageManifest(
            new Filesystem,
            $basePath,
            $basePath.'/bootstrap/cache/packages.php',
        ))->build();
    }
}
