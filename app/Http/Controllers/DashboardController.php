<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard/Index', [

            'summary' => [

                'totalProduct' => Product::count(),

                'totalStock' => Product::sum('stock'),

                'stockInToday' => StockTransaction::where('type','IN')
                    ->whereDate('created_at',today())
                    ->sum('qty'),

                'stockOutToday' => StockTransaction::where('type','OUT')
                    ->whereDate('created_at',today())
                    ->sum('qty'),

            ],

            'activities' => StockTransaction::with('product','user')
                ->latest()
                ->take(10)
                ->get()

        ]);
    }
}