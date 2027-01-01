
@extends('layouts.app')

@section('title', 'Laporan Keuangan - MyFinance')

@section('content')

<h1 class="page-title">Laporan Keuangan</h1>
<p class="subtitle">Laporan pemasukan dan pengeluaran bulanan.</p>

<div class="table-card">

    <form action="{{ route('transactions.report') }}" method="GET"
          style="display:flex; gap:15px; flex-wrap:wrap; margin-bottom:25px;">

        <div class="form-group">
            <label>Bulan</label>
            <select name="month" class="form-control">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ sprintf('%02d', $m) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="year"
                   class="form-control"
                   value="{{ $year }}" min="2000" max="2100">
        </div>

        <div class="form-group" style="align-self:flex-end;">
            <button type="submit" class="btn btn-primary">
                Tampilkan Laporan
            </button>
        </div>
    </form>

    <h3>Ringkasan {{ sprintf('%02d', $month) }}/{{ $year }}</h3>

    <div class="cards" style="margin-top:20px;">

        <div class="card">
            <div class="card-label">Total Pemasukan</div>
            <div class="card-value income">
                Rp {{ number_format((float) $totalIncome, 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="card-label">Total Pengeluaran</div>
            <div class="card-value expense">
                Rp {{ number_format((float) $totalExpense, 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="card-label">Selisih</div>
            <div class="card-value balance">
                Rp {{ number_format((float) $balance, 0, ',', '.') }}
            </div>
        </div>

    </div>

    @php
    $chartMax = max(
        (float) $totalIncome,
        (float) $totalExpense,
        1
    );

    $incomeWidth = ((float) $totalIncome / $chartMax) * 100;
    $expenseWidth = ((float) $totalExpense / $chartMax) * 100;
@endphp

<div class="chart-card">

    <h3>Perbandingan Keuangan</h3>

    <p class="subtitle" style="margin-top:8px; margin-bottom:0;">
        Perbandingan pemasukan dan pengeluaran bulan ini.
    </p>

    <div class="chart-row">

        <div class="chart-label income">
            Pemasukan
        </div>

        <div class="chart-track">
            <div class="chart-bar-income"
                 style="width: {{ $incomeWidth }}%;">
            </div>
        </div>

        <div class="chart-amount">
            Rp {{ number_format((float) $totalIncome, 0, ',', '.') }}
        </div>

    </div>

    <div class="chart-row">

        <div class="chart-label expense">
            Pengeluaran
        </div>

        <div class="chart-track">
            <div class="chart-bar-expense"
                 style="width: {{ $expenseWidth }}%;">
            </div>
        </div>

        <div class="chart-amount">
            Rp {{ number_format((float) $totalExpense, 0, ',', '.') }}
        </div>

    </div>

</div>

    <h3>Detail Transaksi</h3>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Transaksi</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->title }}</td>
                    <td>{{ $transaction->category }}</td>
                    <td>
                        {{ $transaction->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td>
                        Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada transaksi pada bulan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection