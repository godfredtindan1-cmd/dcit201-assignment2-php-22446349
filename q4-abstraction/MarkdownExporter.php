<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 4 - Abstraction
 */

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . "\n\n";
        $header .= '| ' . implode(' | ', $columns) . " |\n";
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(fn($v) => (string)$v, $row)) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
