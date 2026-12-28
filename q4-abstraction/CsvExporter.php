<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264
declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    public function formatRow(array $row): string
    {
        return implode(',', $row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
