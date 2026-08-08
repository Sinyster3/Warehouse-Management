<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StockTransactionController extends Controller
{
    public function stockIn()
    {
        return Inertia::render('StockIn/Index', [
            'products' => Product::orderBy('name')->get()
        ]);
    }

    public function storeIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:1',
            'note' => 'nullable'
        ]);

        DB::transaction(function () use ($request) {

            $product = Product::findOrFail($request->product_id);

            $product->increment('stock', $request->qty);

            StockTransaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'IN',
                'qty' => $request->qty,
                'note' => $request->note,
            ]);

        });

        return redirect()->route('stock.in')
            ->with('success', 'Barang masuk berhasil disimpan.');
    }

    public function stockOut()
    {
        return Inertia::render('StockOut/Index', [
            'products' => Product::orderBy('name')->get()
        ]);
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:1',
            'note' => 'nullable'
        ]);

        DB::transaction(function () use ($request) {

            $product = Product::findOrFail($request->product_id);

            if ($product->stock < $request->qty) {
                return back()->withErrors([
                    'qty' => 'Stock tidak mencukupi.'
                ]);
            }

            $product->decrement('stock', $request->qty);

            StockTransaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'OUT',
                'qty' => $request->qty,
                'note' => $request->note,
            ]);

        });

        return redirect()->route('stock.out')
            ->with('success', 'Barang keluar berhasil disimpan.');
    }
}