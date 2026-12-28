<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 | 
declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract public function formatHeader(array $columns): string;

    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if (count($rows) > 0) {
            $lines[] = $this->formatHeader(array_keys($rows[0]));
        }
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        
        $lines[] = '';
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
