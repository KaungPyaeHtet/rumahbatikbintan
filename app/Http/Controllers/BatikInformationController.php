<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Support\BatikGuide;
use App\Support\WorkshopContent;
use App\Support\SiteLanguage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BatikInformationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $content = SiteLanguage::content(array_merge(SiteLanguage::defaults(), SiteContent::pluck('value', 'key')->all()));
        $dyePlants = WorkshopContent::plants($content);
        $workshopPackages = WorkshopContent::packages($content);
        $stampMotifs = BatikGuide::motifs($content);
        $manesMotif = array_shift($stampMotifs);
        $processSteps = BatikGuide::steps($content);
        $designs = BatikGuide::designs($content);
        $guidedMode = $request->query('guide') === '1';

        $cleanWa = preg_replace('/[^0-9]/', '', $content['whatsapp_number'] ?? '6285179915856');
        if (str_starts_with($cleanWa, '0')) {
            $cleanWa = '62'.substr($cleanWa, 1);
        }
        $cleanWa = $cleanWa ?: '6285179915856';

        return view('batik-information', compact('content', 'manesMotif', 'stampMotifs', 'processSteps', 'designs', 'cleanWa', 'guidedMode', 'dyePlants', 'workshopPackages'));
    }
}
