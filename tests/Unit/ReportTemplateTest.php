<?php

namespace Tests\Unit;

use App\Reports\Report;
use PHPUnit\Framework\TestCase;

class ReportTemplateTest extends TestCase
{
    private function report(array $rows): Report
    {
        return new class($rows) extends Report {
            public function __construct(private array $data) {}

            protected function title(): string { return 'Tiny report'; }
            protected function rows(): array { return $this->data; }
            protected function formatRow(array $row): string { return "item {$row['n']}"; }
        };
    }

    public function test_the_template_fixes_the_order_of_the_steps(): void
    {
        $text = $this->report([['n' => 1], ['n' => 2]])->render();

        $this->assertSame(
            "Tiny report\n--------------------\nitem 1\nitem 2\nEnd of report",
            $text
        );
    }

    public function test_an_empty_report_still_has_title_and_footer(): void
    {
        $this->assertSame(
            "Tiny report\n--------------------\nEnd of report",
            $this->report([])->render()
        );
    }

    public function test_render_cannot_be_overridden(): void
    {
        $method = new \ReflectionMethod(Report::class, 'render');

        $this->assertTrue($method->isFinal());
    }
}
