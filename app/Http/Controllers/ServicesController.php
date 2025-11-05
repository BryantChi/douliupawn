<?php

namespace App\Http\Controllers;

use App\Repositories\Admin\SeoSettingRepository;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    //

    public function motorcycleLoan()
    {
        $seoInfo = SeoSettingRepository::getInfo('/motorcycle-loan');
        return view('motorcycle-loan', compact('seoInfo'));
    }

    public function carLoan()
    {
        $seoInfo = SeoSettingRepository::getInfo('/car-loan');
        return view('car-loan', compact('seoInfo'));
    }

    public function goldLoan()
    {
        $seoInfo = SeoSettingRepository::getInfo('/gold-loan');
        return view('gold-loan', compact('seoInfo'));
    }

    public function diamondLoan()
    {
        $seoInfo = SeoSettingRepository::getInfo('/diamond-loan');
        return view('diamond-loan', compact('seoInfo'));
    }

    public function salaryAdvance()
    {
        $seoInfo = SeoSettingRepository::getInfo('/salary-advance');
        return view('salary-advance', compact('seoInfo'));
    }

    public function luxuryWatchLoan()
    {
        $seoInfo = SeoSettingRepository::getInfo('/luxury-watch-loan');
        return view('luxury-watch-loan', compact('seoInfo'));
    }
}
