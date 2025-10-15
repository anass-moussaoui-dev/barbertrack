<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function pricing()
    {
        // TODO: Return pricing page
        return view('pages.pricing');
    }

    public function features()
    {
        // TODO: Return features page
        return view('pages.features');
    }

    public function docs()
    {
        // TODO: Return documentation / help page
        return view('pages.docs');
    }
}
