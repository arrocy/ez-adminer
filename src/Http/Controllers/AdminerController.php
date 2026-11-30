<?php

namespace Arrocy\Adminer\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AdminerController extends Controller
{
    public function index(): View
    {
        $adminerScriptPath = dirname(__DIR__, 3).'/tools/adminer-6.3.1-en.php';

        return view('adminer::index', compact('adminerScriptPath'));
    }
}
