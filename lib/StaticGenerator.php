<?php

declare(strict_types=1);

final class StaticGenerator
{
    public function __construct(private string $outputDir)
    {
        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0775, true);
        }
    }

    /**
     * Generates a static HTML file for the homepage.
     *
     * @param array<int, array<string, mixed>> $products
     */
    public function generateHomePage(array $products): string
    {
        ob_start();
        include __DIR__ . '/../templates/static_home.php';
        $content = ob_get_clean() ?: '';

        $filePath = $this->outputDir . '/index.html';
        file_put_contents($filePath, $content);

        return $filePath;
    }
}
