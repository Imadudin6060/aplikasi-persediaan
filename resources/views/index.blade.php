@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Laporan Transaksi</h2>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('laporan.index') }}" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <label>Tipe Laporan</label>
                <select name="type" class="form-control">
                    <option value="all" {{ $type == 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="harian" {{ $type == 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ $type == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ $type == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" value="{{ $tanggal_awal }}">
            </div>
            <div class="col-md-3">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggal_akhir }}">
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Barang Masuk</h5>
                    <h3>Rp {{ number_format($total_masuk, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Barang Keluar</h5>
                    <h3>Rp {{ number_format($total_keluar, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Barang Masuk -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Transaksi Masuk</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Distributor</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($masuk as $item)
                    <tr>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->barang->nama_barang }}</td>
                        <td>{{ $item->distributor->nama_toko }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->harga_satuan, 2) }}</td>
                        <td>Rp {{ number_format($item->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Barang Keluar -->
    <div class="card">
        <div class="card-header">
            <h5>Transaksi Keluar</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Pembeli</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keluar as $item)
                    <tr>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->barang->nama_barang }}</td>
                        <td>{{ $item->nama_pembeli }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->harga_satuan, 2) }}</td>
                        <td>Rp {{ number_format($item->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
