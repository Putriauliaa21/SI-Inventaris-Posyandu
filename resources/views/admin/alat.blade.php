@extends('layouts.app')

@section('title', 'Data Alat')
@section('page-title', 'Data Alat Posyandu')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h5>Data Alat</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-plus"></i> Tambah Alat
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alat as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->kode_alat }}</td>
                        <td>{{ $item->nama_alat }}</td>
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->lokasi ?? '-' }}</td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('alat.destroy', $item->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- MODAL EDIT -->
                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <form method="POST" action="{{ route('alat.update', $item->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5>Edit Alat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body row">
                                        <div class="col-md-6 mb-3">
                                            <label>Kode Alat</label>
                                            <input type="text" name="kode_alat"
                                                   value="{{ $item->kode_alat }}"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Nama Alat</label>
                                            <input type="text" name="nama_alat"
                                                   value="{{ $item->nama_alat }}"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Kategori</label>
                                            <select name="kategori_alat_id" class="form-select" required>
                                                @foreach($kategori as $k)
                                                <option value="{{ $k->id }}"
                                                    {{ $item->kategori_alat_id == $k->id ? 'selected' : '' }}>
                                                    {{ $k->nama_kategori }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Kondisi</label>
                                            <select name="kondisi" class="form-select">
                                                @foreach(['Baik','Rusak','Perlu Perbaikan'] as $kondisi)
                                                <option value="{{ $kondisi }}"
                                                    {{ $item->kondisi == $kondisi ? 'selected' : '' }}>
                                                    {{ $kondisi }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Jumlah</label>
                                            <input type="number" name="jumlah"
                                                   value="{{ $item->jumlah }}"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Lokasi</label>
                                            <input type="text" name="lokasi"
                                                   value="{{ $item->lokasi }}"
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL CREATE -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('alat.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row">
                    <div class="col-md-6 mb-3">
                        <label>Kode Alat</label>
                        <input type="text" name="kode_alat" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kategori</label>
                        <select name="kategori_alat_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-select">
                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
