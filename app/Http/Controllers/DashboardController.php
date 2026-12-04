<?php

namespace App\Http\Controllers;

use App\Models\AuditReport;
use Illuminate\View\View;

class DashboardController
{
    public function __invoke(): View
    {
        $audits = AuditReport::latest()->limit(8)->get();

        return view('dashboard', [
            'audits' => $audits,
            'totalAudits' => AuditReport::count(),
            'averageScore' => (int) round(AuditReport::avg('score') ?? 0),
            'criticalIssues' => AuditReport::query()->get()->sum(fn ($audit) => collect($audit->issues)->where('severity', 'critical')->count()),
        ]);
    }
}
