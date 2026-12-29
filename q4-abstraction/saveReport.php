<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 4 - Abstraction
 */

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/../output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    $content = $e->export($rows);
    file_put_contents($path, $content);
    return $path;
}
