<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use App\Models\Faq;
use App\Models\PlaystationUnit;
use App\Models\RentalPackage;

class HomeController extends Controller
{
    public function index()
    {
        $setting = BusinessSetting::active();

        $packages = RentalPackage::where(
            'is_active',
            true
        )->get();

        $unitCount = PlaystationUnit::where(
            'is_active',
            true
        )
            ->where('status', 'available')
            ->count();

        $faqs = Faq::where(
            'is_published',
            true
        )
            ->orderBy('seq')
            ->get();

        return view(
            'home',
            compact(
                'setting',
                'packages',
                'unitCount',
                'faqs'
            )
        );
    }
}
