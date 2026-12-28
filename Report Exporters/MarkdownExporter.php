<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 | 
declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    public function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
