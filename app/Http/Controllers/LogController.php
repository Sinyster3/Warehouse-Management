<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Inertia\Inertia;

class LogController extends Controller
{
    public function index()
    {
        return Inertia::render('Logs/Index', [
            'logs' => StockTransaction::with('product','user')
                ->latest()
                ->get()
        ]);
    }
}