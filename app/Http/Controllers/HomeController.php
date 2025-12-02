<?php

namespace App\Http\Controllers;

use App\Models\Topico;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $topicos = Topico::with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('home', compact('topicos'));
    }
}
