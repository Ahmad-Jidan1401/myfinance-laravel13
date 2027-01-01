<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    // Menampilkan dashboard, pencarian, dan filter transaksi
    public function index(Request $request)
    {
        // Total seluruh pemasukan
        $totalIncome = Transaction::where('type', 'income')->sum('amount');

        // Total seluruh pengeluaran
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');

        // Menghitung saldo
        $balance = $totalIncome - $totalExpense;

        // Query transaksi
        $query = Transaction::query();

        // Pencarian berdasarkan nama atau kategori
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => ['nullable', Rule::in(['income', 'expense'])],
        ]);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan jenis transaksi
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        // Menampilkan transaksi terbaru
        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return view('transactions.index', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }

    // Menampilkan formulir transaksi
    public function create()
    {
        return view('transactions.create');
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        Transaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Mengedit transaksi
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    // Memperbarui transaksi
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // Menampilkan laporan keuangan bulanan
    public function report(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $query = Transaction::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month);

        // Mengambil transaksi berdasarkan bulan dan tahun
        $transactions = (clone $query)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        // Menghitung pemasukan bulanan
        $totalIncome = (clone $query)
            ->where('type', 'income')
            ->sum('amount');

        // Menghitung pengeluaran bulanan
        $totalExpense = (clone $query)
            ->where('type', 'expense')
            ->sum('amount');

        // Menghitung selisih
        $balance = $totalIncome - $totalExpense;

        return view('transactions.report', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'month',
            'year'
        ));
    }
}
