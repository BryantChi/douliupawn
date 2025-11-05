<?php

namespace App\Http\Controllers;

use App\Models\Admin\ActivityInfo;
use App\Models\Admin\CaseInfo;
use App\Models\Admin\Course;
use App\Models\Admin\Konwledge;
use App\Repositories\Admin\SeoSettingRepository;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function index()
    {
        $seoInfo = SeoSettingRepository::getInfo('/*');
        $casesInfo = CaseInfo::orderBy('created_at', 'desc')->take(1)->get();
        return view('index')
            ->with('seoInfo', $seoInfo)
            ->with('casesInfo', $casesInfo);
    }
}
