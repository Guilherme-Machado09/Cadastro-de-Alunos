<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlunos = Aluno::count();
    
        $ultimosAlunos = Aluno::latest()->take(5)->get();

        return view('dashboard', compact('totalAlunos', 'ultimosAlunos'));
    }
}