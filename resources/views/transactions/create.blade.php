
@extends('layouts.app')

@section('title', 'Tambah Transaksi - MyFinance')

@section('content')

    <h1 class="page-title">Tambah Transaksi</h1>
    <p class="subtitle">Catat pemasukan atau pengeluaran keuanganmu.</p>

    <div class="table-card">

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Transaksi</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Gaji bulanan"
                    required
                >
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Uang (Rp)</label>
                <input
                    type="number"
                    name="amount"
                    class="form-control"
                    value="{{ old('amount') }}"
                    placeholder="Contoh: 500000"
                    min="0.01"
                    step="0.01"
                    required
                >
                @error('amount')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenis Transaksi</label>
                <select name="type" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                        Pemasukan
                    </option>
                    <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                        Pengeluaran
                    </option>
                </select>
                @error('type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Gaji">Gaji</option>
                    <option value="Uang Saku">Uang Saku</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Transportasi">Transportasi</option>
                    <option value="Belanja">Belanja</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                @error('category')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Transaksi</label>
                <input
                    type="date"
                    name="transaction_date"
                    class="form-control"
                    value="{{ old('transaction_date', date('Y-m-d')) }}"
                    required
                >
                @error('transaction_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan (Opsional)</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Tambahkan keterangan transaksi..."
                >{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Transaksi
            </button>

            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

@endsection
