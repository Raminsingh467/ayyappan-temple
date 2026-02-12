<?php

namespace App\Http\Controllers;

use App\Models\Temple;
use Illuminate\View\View;

class TempleController extends Controller
{
    public function index(): View
    {
        $temple = Temple::first(); // fetch Ayyappan Temple

        return view('temple.index', compact('temple'));
    }
}
