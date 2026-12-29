<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);

        $output = $this->formatHeader($columns) . PHP_EOL;

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}