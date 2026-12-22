<?php
// Name: ISABELLA NAA DEDEI GODSON-AMAMOO
// Student ID: 22488850
// Question 4: Abstraction

declare(strict_types=1);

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

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    // The fixed steps: header, rows, footer
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $lines = [$this->formatHeader(array_keys($rows[array_key_first($rows)]))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $text = (string) $value;
            // Quote values containing a comma, quote or new line
            if (strpbrk($text, ",\"\n") !== false) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $values[] = $text;
        }
        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string
    {
        // A | inside a value would break the table, so escape it
        $values = str_replace('|', '\|', array_map('strval', $row));
        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // The blank line ends the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }

    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}
