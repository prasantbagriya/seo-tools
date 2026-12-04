<?php

namespace App\\Http\\Controllers;

use App\\Models\\AuditReport;
use App\\Models\\PageSpeedReport;
use App\\Models\\SearchConsoleImport;
use App\\Models\\SiteCrawl;
use Illuminate\\View\\View;

class DashboardController
{
    public function __invoke(): View
    {
        $audits = AuditReport::latest()->limit(8)->get();
        $crawls = SiteCrawl::latest()->limit(6)->get();
        $pageSpeedReports = PageSpeedReport::latest()->limit(5)->get();
        $searchConsoleImports = SearchConsoleImport::latest()->limit(5)->get();

        return view('dashboard', [
            'audits' => $audits,
            'crawls' => $crawls,
            'pageSpeedReports' => $pageSpeedReports,
            'searchConsoleImports' => $searchConsoleImports,
            'totalAudits' => AuditReport::count(),
            'averageScore' => (int) round(AuditReport::avg('score') ?? 0),
            'criticalIssues' => AuditReport::query()->get()->sum(fn ($audit) => collect($audit->issues)->where('severity', 'critical')->count()),
        ]);
    }
}
