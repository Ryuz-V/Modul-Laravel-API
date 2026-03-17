<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Store a new transaction (Peminjaman/Pengembalian).
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:peminjaman,pengembalian',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
        ]);

        return DB::transaction(function () use ($request) {
            $item = Item::lockForUpdate()->find($request->item_id);

            if ($request->type === 'peminjaman') {
                if ($item->stock < $request->quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => ['Stok barang tidak mencukupi.'],
                    ]);
                }
                $item->decrement('stock', $request->quantity);
            } else {
                // pengembalian
                $item->increment('stock', $request->quantity);
            }

            $transaction = Transaction::create([
                'user_id' => $request->user()->id,
                'item_id' => $request->item_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'transaction_date' => $request->transaction_date,
            ]);

            return response()->json([
                'message' => 'Transaksi berhasil dicatat',
                'transaction' => $transaction->load(['user', 'item']),
                'current_stock' => $item->stock,
            ], 201);
        });
    }

    /**
     * Display transaction history.
     */
    public function history()
    {
        $transactions = Transaction::with(['user', 'item'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($transactions);
    }
}
