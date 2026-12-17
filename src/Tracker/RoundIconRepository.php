<?php

namespace Gems\Tracker;

use DirectoryIterator;
use Mezzio\Helper\UrlHelper;

class RoundIconRepository
{

    private string $basePath;

    private string $publicDir;
    private array $iconDirs;
    public function __construct(
        array $config,
        UrlHelper $urlHelper,
    )
    {
        $this->basePath = $urlHelper->getBasePath();
        $this->iconDirs = $config['tracker']['iconDirs'] ?? [];
        $this->publicDir = $config['publicDir'] ?? '';

    }

    public function getAvailableIcons(): array
    {
        $icons = [];
        foreach($this->iconDirs as $iconDir) {
            $serverDir = $this->publicDir . $iconDir;
            if (file_exists($serverDir)) {
                $iterator = new DirectoryIterator($serverDir);
                foreach ($iterator as $fileInfo) {
                    if (!$fileInfo->isFile() || !$fileInfo->isReadable()) {
                        continue;
                    }
                    $filename = $fileInfo->getFilename();
                    $icons[$filename] = $this->basePath . $iconDir . $filename;
                }
            }
        }
        ksort($icons);
        return $icons;
    }
}