<?php

namespace App\Http\Controllers;

use App\Models\Inspector;
use Illuminate\Contracts\View\View;

/** Halaman-halaman Blade. Data dinamis (iklan, chat) diambil frontend lewat endpoint /api/*. */
class PageController extends Controller
{
    public function home(): View
    {
        return view('home', ['inspectors' => Inspector::available()->get()]);
    }

    public function sell(): View
    {
        return view('sell');
    }

    public function dashboard(): View
    {
        return view('dashboard', ['inspectors' => Inspector::available()->get()]);
    }

    public function chat(): View
    {
        return view('chat');
    }
}
