<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        if (!mkdir($directory, 0777, true)) {
            throw new RuntimeException(
                "Could not create output directory."
            );
        }
    }

    $filePath = "output/" . $basename . "." .
        $e->getFileExtension();

    $result = file_put_contents(
        __DIR__ . '/' . $filePath,
        $e->export($rows)
    );

    if ($result === false) {
        throw new RuntimeException(
            "Could not save report."
        );
    }

    return $filePath;
}
