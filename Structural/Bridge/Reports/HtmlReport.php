<?php


namespace structural\Bridge\Reports;


use structural\Bridge\Reports\ReportBridge;

class HtmlReport implements ReportBridge
{

    public function showGrade1Report(): string
    {
        return '<h1>This is a grade 1 report</h1>';
    }

    public function showGrade2Report(): string
    {
        return '<h1>This is a grade 2 report</h1>';
    }

    public function showGrade3Report(): string
    {
        return '<h1>This is a grade 3 report</h1>';
    }

}