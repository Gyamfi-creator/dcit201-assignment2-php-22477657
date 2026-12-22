<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(
        array $columns
    ): string {
        $header = "# " . $this->title . "\n\n";

        if (empty($columns)) {
            return $header;
        }

        $header .= "| " .
            implode(" | ", $columns) . " |\n";

        $separator = array_fill(
            0,
            count($columns),
            "---"
        );

        $header .= "| " .
            implode(" | ", $separator) . " |\n";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " .
            implode(" | ", array_values($row)) .
            " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
