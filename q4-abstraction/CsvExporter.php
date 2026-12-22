<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, $values, ',', '"', '');

        rewind($stream);

        $line = stream_get_contents($stream);

        fclose($stream);

        return $line;
    }

    protected function formatHeader(
        array $columns
    ): string {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
