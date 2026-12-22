<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(
        array $columns
    ): string;

    abstract protected function formatRow(
        array $row
    ): string;

    protected function formatFooter(int $count): string
    {
        return "\nTotal Records: " . $count . "\n" .
            $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $columns = [];

        if (!empty($rows)) {
            $columns = array_keys(reset($rows));
        }

        $report = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $report .= $this->formatRow($row);
        }

        $report .= $this->formatFooter(count($rows));

        return $report;
    }
}
