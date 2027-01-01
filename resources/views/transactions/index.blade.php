
@extends('layouts.app')

@section('title', 'Dashboard - MyFinance')

@section('content')

    <h1 class="page-title">Dashboard Keuangan</h1>
    <p class="subtitle">
        Selamat datang di aplikasi pencatatan keuangan pribadi.
    </p>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            + Tambah Transaksi
        </a>
    </div>

    <div class="cards">

        <div class="card">
            <div class="card-label">Total Saldo</div>
            <div class="card-value balance">
                Rp {{ number_format((float) $balance, 0, ',', '.') }}
            </div>
        </div>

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

    </div>

    <div class="table-card">

        <h3>Riwayat Transaksi</h3>

<form action="{{ route('transactions.index') }}" method="GET"
style="display:flex; gap:12px; flex-wrap:wrap; margin-top:20px; margin-bottom:20px;">

<input
  type="text"
  name="search"
  class="form-control"
  placeholder="Cari nama atau kategori transaksi..."
  value="{{ request('search') }}"
  style="flex:1; min-width:200px;"
>

<select name="type" class="form-control"
      style="width:auto; min-width:160px;">

  <option value="">Semua Transaksi</option>

  <option value="income"
      {{ request('type') == 'income' ? 'selected' : '' }}>
      Pemasukan
  </option>

  <option value="expense"
      {{ request('type') == 'expense' ? 'selected' : '' }}>
      Pengeluaran
  </option>

</select>

<button type="submit" class="btn btn-primary">
  Cari
</button>

<a href="{{ route('transactions.index') }}"
 class="btn btn-secondary">
  Reset
</a>
</form>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Transaksi</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $transaction->title }}</td>

                        <td>{{ $transaction->category }}</td>

                        <td>
                            {{ $transaction->transaction_date->format('d/m/Y') }}
                        </td>

                        <td>
                            @if($transaction->type == 'income')
                                <span class="badge badge-income">Pemasukan</span>
                            @else
                                <span class="badge badge-expense">Pengeluaran</span>
                            @endif
                        </td>

                        <td>
                            Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}

<td>
    <a href="{{ route('transactions.edit', $transaction->id) }}"
       class="btn btn-secondary">
        Edit
    </a>

    <form action="{{ route('transactions.destroy', $transaction->id) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn"
                style="background:#fee2e2;color:#dc2626;">
            Hapus
        </button>
    </form>
</td>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada transaksi. Silakan tambahkan transaksi pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection
