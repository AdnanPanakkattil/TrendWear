<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class BannerController extends Controller
{
    /**
     * Display the banner settings page.
     */
    public function index(): View
    {
        return view('settings::banner');
    }
}
