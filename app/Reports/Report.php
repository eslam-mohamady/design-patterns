<?php

namespace App\Reports;

/** TEMPLATE METHOD: render() fixes the steps, subclasses fill in the parts. */
abstract class Report
{
    final public function render(): string
    {
        $lines = [$this->title(), str_repeat('-', 20)];
        foreach ($this->rows() as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->footer();

        return implode("\n", $lines);
    }

    abstract protected function title(): string;
    abstract protected function rows(): array;
    abstract protected function formatRow(array $row): string;

    protected function footer(): string { return 'End of report'; }
}
