
@extends('layouts.app')

@section('title', 'Edit Transaksi - MyFinance')

@section('content')

<h1 class="page-title">Edit Transaksi</h1>
<p class="subtitle">Perbarui informasi transaksi keuanganmu.</p>

<div class="table-card">

    <form action="{{ route('transactions.update', $transaction->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Transaksi</label>
            <input type="text" name="title"
                class="form-control"
                value="{{ old('title', $transaction->title) }}"
                required>
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Jumlah Uang (Rp)</label>
            <input type="number" name="amount"
                class="form-control"
                value="{{ old('amount', $transaction->amount) }}"
                min="0.01" step="0.01" required>
            @error('amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenis Transaksi</label>
            <select name="type" class="form-control" required>
                <option value="income"
                    {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>
                    Pemasukan
                </option>

                <option value="expense"
                    {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>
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
                @foreach(['Gaji', 'Uang Saku', 'Makanan', 'Transportasi', 'Belanja', 'Pendidikan', 'Lainnya'] as $category)
                    <option value="{{ $category }}"
                        {{ old('category', $transaction->category) == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Transaksi</label>
            <input type="date" name="transaction_date"
                class="form-control"
                value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                required>
            @error('transaction_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="description"
                class="form-control"
                rows="4">{{ old('description', $transaction->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('transactions.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
