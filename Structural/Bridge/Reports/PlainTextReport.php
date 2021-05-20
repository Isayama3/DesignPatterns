<?php


namespace structural\Bridge\Reports;


use structural\Bridge\Reports\ReportBridge;

class PlainTextReport implements ReportBridge
{

    public function showGrade1Report(): string
    {
        return 'This is a grade 1 report';
    }

    public function showGrade2Report(): string
    {
        return 'This is a grade 2 report';
    }

    public function showGrade3Report(): string
    {
        return 'This is a grade 3 report';
    }
}