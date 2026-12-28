<?php
// Name: Jibril Mohammed | ID: 22489124 | Question 4
declare(strict_types=1);
chdir(__DIR__); // keeps output/ inside this folder

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return implode(",", $columns); }
    protected function formatRow(array $row): string { return implode(",", $row); }
    public function getFileExtension(): string { return "csv"; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n| " . implode(" | ", $columns) . " |\n|"
            . str_repeat(" --- |", count($columns));
    }
    protected function formatRow(array $row): string { return "| " . implode(" | ", $row) . " |"; }
    protected function formatFooter(int $count): string { return "\n" . parent::formatFooter($count); }
    public function getFileExtension(): string { return "md"; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["ID" => "10000001", "Name" => "Ama", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi", "Score" => 72],
    ["ID" => "10000003", "Name" => "Esi", "Score" => 64],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-28"),
    new MarkdownExporter("Lab Scores", "2026-12-28"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo "Saved: " . saveReport($exporter, $rows, "lab-scores") . PHP_EOL;
}

try {
    new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}