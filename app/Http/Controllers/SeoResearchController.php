<?php

namespace App\Http\Controllers;

use App\Models\SeoResearchReport;
use App\Services\DataForSeoResearchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SeoResearchController
{
    public function index(): View { return view('research.index', ['reports' => SeoResearchReport::latest()->paginate(15)]); }

    public function keywords(Request $request, DataForSeoResearchService $service): RedirectResponse
    {
        $data = $request->validate(['keyword'=>['required','string','min:2','max:255'],'mode'=>['required','in:suggestions,ideas'],'location_code'=>['required','integer','min:1'],'language_code'=>['required','regex:/^[a-z]{2}$/']]);
        try {
            $result = $service->keywordIdeas(trim($data['keyword']), (int)$data['location_code'], $data['language_code'], $data['mode']);
            $report = SeoResearchReport::create(['type'=>$data['mode']==='ideas'?'keyword_ideas':'keyword_magic','keyword'=>trim($data['keyword']),'location_code'=>$data['location_code'],'language_code'=>$data['language_code'],'data'=>['items'=>$result['items'],'summary'=>$result['summary']],'provider_cost'=>$result['cost']]);
            return redirect()->route('research.show',$report)->with('success','Keyword data received from DataForSEO.');
        } catch (Throwable $e) { report($e); return back()->withErrors(['provider'=>$e->getMessage()])->withInput(); }
    }

    public function competitor(Request $request, DataForSeoResearchService $service): RedirectResponse
    {
        $data = $request->validate(['target'=>['required','string','max:255','regex:/^[a-z0-9.-]+$/i'],'competitor'=>['required','string','max:255','different:target','regex:/^[a-z0-9.-]+$/i'],'location_code'=>['required','integer','min:1'],'language_code'=>['required','regex:/^[a-z]{2}$/']]);
        try {
            $domain = strtolower(preg_replace('/^www\./i','',$data['target'])); $competitor = strtolower(preg_replace('/^www\./i','',$data['competitor']));
            $result = $service->domainIntersection($domain,$competitor,(int)$data['location_code'],$data['language_code']);
            $report = SeoResearchReport::create(['type'=>'competitor_gap','target'=>$domain,'competitor'=>$competitor,'location_code'=>$data['location_code'],'language_code'=>$data['language_code'],'data'=>['items'=>$result['items'],'summary'=>$result['summary']],'provider_cost'=>$result['cost']]);
            return redirect()->route('research.show',$report);
        } catch (Throwable $e) { report($e); return back()->withErrors(['provider'=>$e->getMessage()])->withInput(); }
    }

    public function backlinks(Request $request, DataForSeoResearchService $service): RedirectResponse
    {
        $data = $request->validate(['target'=>['required','string','max:255','regex:/^[a-z0-9.-]+$/i']]);
        $domain = strtolower(preg_replace('/^www\./i','',$data['target']));
        try {
            $summary = $service->backlinkSummary($domain); $links = $service->backlinks($domain);
            $report = SeoResearchReport::create(['type'=>'backlinks','target'=>$domain,'data'=>['summary'=>$summary['summary'],'items'=>$links['items']],'provider_cost'=>(float)($summary['cost']??0)+(float)($links['cost']??0)]);
            return redirect()->route('research.show',$report);
        } catch (Throwable $e) { report($e); return back()->withErrors(['provider'=>$e->getMessage()])->withInput(); }
    }

    public function show(SeoResearchReport $report): View { return view('research.show',compact('report')); }
}
