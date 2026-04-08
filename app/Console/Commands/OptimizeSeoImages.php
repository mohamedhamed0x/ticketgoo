<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Symfony\Component\Finder\Finder;

class OptimizeSeoImages extends Command
{
    protected $signature = 'seo:optimize-images
        {--path=public/website-assets : Directory to optimize recursively}
        {--quality=82 : Output quality for JPEG and WebP}
        {--max-width=1920 : Maximum width}
        {--max-height=1920 : Maximum height}
        {--dry-run : Show estimated output without writing files}';

    protected $description = 'Optimize website images for SEO and performance by resizing and recompressing.';

    public function handle(): int
    {
        $relativePath = (string) $this->option('path');
        $targetPath = base_path(trim($relativePath, " \t\n\r\0\x0B/\\"));

        if (!is_dir($targetPath)) {
            $this->error("Directory not found: {$targetPath}");
            return self::FAILURE;
        }

        $quality = max(40, min(100, (int) $this->option('quality')));
        $maxWidth = max(320, (int) $this->option('max-width'));
        $maxHeight = max(320, (int) $this->option('max-height'));
        $dryRun = (bool) $this->option('dry-run');

        $finder = Finder::create()
            ->files()
            ->in($targetPath)
            ->ignoreDotFiles(true)
            ->name('/\.(jpe?g|png|webp)$/i');

        $totalFiles = iterator_count(clone $finder);
        if ($totalFiles === 0) {
            $this->warn('No JPG/PNG/WebP files found in target directory.');
            return self::SUCCESS;
        }

        $this->info('Starting SEO image optimization...');
        $this->line("Target: {$targetPath}");
        $this->line("Files: {$totalFiles}");
        $this->line('Mode: '.($dryRun ? 'dry-run' : 'write'));

        $manager = new ImageManager(new Driver());
        $bar = $this->output->createProgressBar($totalFiles);
        $bar->start();

        $processed = 0;
        $skipped = 0;
        $unchanged = 0;
        $totalBefore = 0;
        $totalAfter = 0;

        foreach ($finder as $file) {
            $path = $file->getRealPath();

            if (!is_string($path)) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $before = filesize($path) ?: 0;
            $totalBefore += $before;

            try {
                $image = $manager->read($path);
                $image = $image->scaleDown(width: $maxWidth, height: $maxHeight);

                $extension = strtolower($file->getExtension());
                $encoded = match ($extension) {
                    'jpg', 'jpeg' => $image->toJpeg($quality),
                    'png' => $image->toPng(),
                    'webp' => $image->toWebp($quality),
                    default => null,
                };

                if ($encoded === null) {
                    $skipped++;
                    $totalAfter += $before;
                    $bar->advance();
                    continue;
                }

                $binary = (string) $encoded;
                $optimizedSize = strlen($binary);

                if ($optimizedSize <= 0 || $optimizedSize >= $before) {
                    $unchanged++;
                    $totalAfter += $before;
                    $bar->advance();
                    continue;
                }

                if ($dryRun) {
                    $after = $optimizedSize;
                } else {
                    file_put_contents($path, $binary, LOCK_EX);
                    clearstatcache(true, $path);
                    $after = filesize($path) ?: 0;
                }

                $totalAfter += $after;
                $processed++;
            } catch (\Throwable $e) {
                $skipped++;
                $totalAfter += $before;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $saved = max(0, $totalBefore - $totalAfter);
        $savedPct = $totalBefore > 0 ? round(($saved / $totalBefore) * 100, 2) : 0;

        $this->info('Optimization completed.');
        $this->line("Processed: {$processed}");
        $this->line("Skipped: {$skipped}");
        $this->line("Unchanged (no gain): {$unchanged}");
        $this->line('Before: '.$this->formatBytes($totalBefore));
        $this->line('After: '.$this->formatBytes($totalAfter));
        $this->line('Saved: '.$this->formatBytes($saved)." ({$savedPct}%)");

        return self::SUCCESS;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = max(0, $bytes);
        $power = $size > 0 ? (int) floor(log($size, 1024)) : 0;
        $power = min($power, count($units) - 1);

        $value = $size / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 2).' '.$units[$power];
    }
}
