<?php

namespace App\Http\Controllers;

use App\Models\AuditReport;
use App\Services\SiteAuditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SiteAuditController
{
    public function store(Request $request, SiteAuditor $auditor): RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        try {
            $result = $auditor->audit($validated['url']);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'url' => 'The page could not be audited. Check that the URL is publicly accessible and try again.',
            ]);
        }

        $audit = AuditReport::create($result);

        return redirect()->route('audits.show', $audit)->with('success', 'Website audit completed.');
    }

    public function show(AuditReport $auditReport): View
    {
        return view('audits.show', ['audit' => $auditReport]);
    }
}
