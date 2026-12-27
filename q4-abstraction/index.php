<?php
declare(strict_types=1);
// Aberiyele Moses Wepia | Student ID: 22468921 | Question 4

interface Exportable { public function export(array $rows): string; public function getFileExtension(): string; }

trait Timestampable
{
    protected function stamp(string $date): string { return 'Generated on ' . $date; }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string { return 'Records: ' . $count . ' | ' . $this->stamp($this->date); }
    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) $lines[] = $this->formatRow($row);
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

final class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return implode(',', $columns); }
    protected function formatRow(array $row): string { return implode(',', array_map(static fn(mixed $value): string => (string) $value, array_values($row))); }
    public function getFileExtension(): string { return 'csv'; }
}

final class MarkdownExporter extends ReportExporter
{
    private array $columns = [];
    protected function formatHeader(array $columns): string
    {
        $this->columns = $columns;
        return '# ' . $this->title . "\n\n| " . implode(' | ', $columns) . " |\n| " . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    }
    protected function formatRow(array $row): string { return '| ' . implode(' | ', array_map(static fn(mixed $value): string => (string) $value, array_values($row))) . ' |'; }
    public function getFileExtension(): string { return 'md'; }
    protected function formatFooter(int $count): string { return "\n\n" . parent::formatFooter($count); }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) throw new RuntimeException('Could not create output directory.');
    $safeBasename = basename($basename);
    $path = $directory . '/' . $safeBasename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) throw new RuntimeException('Could not save report.');
    return 'output/' . $safeBasename . '.' . $e->getFileExtension();
}

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 82, 'DCIT 202' => 76],
    ['Student' => 'Kojo Asante', 'DCIT 201' => 74, 'DCIT 202' => 88],
    ['Student' => 'Esi Boateng', 'DCIT 201' => 91, 'DCIT 202' => 69],
];
$csv = new CsvExporter('Lab Scores', '2026-12-26');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-26');
echo "CSV report:\n" . $csv->export($rows) . "\n\nMarkdown report:\n" . $markdown->export($rows) . "\n";
echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";
try { new ReportExporter('Lab Scores', '2026-12-26'); }
catch (Error $error) { echo 'Abstract class instantiation: rejected (' . $error->getMessage() . ")\n"; }
