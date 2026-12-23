<?php

namespace Gems\Tracker;

use DirectoryIterator;
use Mezzio\Helper\UrlHelper;
use Zalt\Html\ImgElement;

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
            $serverDir = $this->publicDir . DIRECTORY_SEPARATOR . $iconDir;
            if (file_exists($serverDir)) {
                $iterator = new DirectoryIterator($serverDir);
                foreach ($iterator as $fileInfo) {
                    if (!$fileInfo->isFile() || !$fileInfo->isReadable()) {
                        continue;
                    }
                    $filename = $fileInfo->getFilename();
                    $url = rtrim($this->basePath, '/') . '/' . trim($iconDir, '/') . '/' . rawurlencode($filename);
                    $icons[$filename] = \MUtil\Html::create('span', $filename, [
                        'data-class' => 'avatar',
                        'data-style' => 'background-image: url(' . $url . ');'
                        ]
                    );

                }
            }
        }
        ksort($icons);
        return $icons;
    }

    public function getIcon(?string $filename): ?ImgElement
    {
        $url = $this->getIconUrl($filename);
        return $url ? ImgElement::imgFile($url, ['class' => 'icon', 'alt' => $filename]) : null;
    }

    public function getIconUrl(?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }
        foreach($this->iconDirs as $iconDir) {
            $dir = trim($iconDir, '/');
            if (is_file($this->publicDir . '/' . $dir . '/' . $filename)) {
                return rtrim($this->basePath, '/') . '/' . $dir . '/' . rawurlencode($filename);
            }

        }
        return null;
    }
}