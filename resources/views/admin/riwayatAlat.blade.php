@extends('layouts.app')

@section('title', 'Riwayat Alat')
@section('page-title', 'Riwayat Alat Posyandu')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Riwayat Alat</h5>
        <button class="btn btn-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#createModal">
            <i class="bi bi-plus"></i> Tambah Riwayat
        </button>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kondisi</th>
                            <th>Keterangan</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $r->alat->nama_alat }}</td>
                            <td>{{ $r->tanggal }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $r->jenis }}
                                </span>
                            </td>
                            <td>
                                @if ($r->kondisi == 'Baik')
                                    <span class="badge bg-success">Baik</span>
                                @elseif ($r->kondisi == 'Rusak')
                                    <span class="badge bg-danger">Rusak</span>
                                @else
                                    <span class="badge bg-warning">Perbaikan</span>
                                @endif
                            </td>
                            <td>{{ $r->keterangan ?? '-' }}</td>
                            <td>
                                {{-- Edit --}}
                                <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $r->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                {{-- Delete --}}
                                <form action="{{ route('riwayatAlat.destroy', $r->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus riwayat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $r->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST"
                                          action="{{ route('riwayatAlat.update', $r->id) }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Riwayat Alat</h5>
                                            <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label">Alat</label>
                                                <select name="alat_id" class="form-control" required>
                                                    @foreach($alat as $a)
                                                        <option value="{{ $a->id }}"
                                                            {{ $r->alat_id == $a->id ? 'selected' : '' }}>
                                                            {{ $a->nama_alat }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Tanggal</label>
                                                <input type="date"
                                                       name="tanggal"
                                                       class="form-control"
                                                       value="{{ $r->tanggal }}" required>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Jenis</label>
                                                <select name="jenis" class="form-control" required>
                                                    @foreach(['Peminjaman','Pengembalian','Perawatan'] as $j)
                                                        <option {{ $r->jenis == $j ? 'selected' : '' }}>
                                                            {{ $j }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Kondisi</label>
                                                <select name="kondisi" class="form-control" required>
                                                    @foreach(['Baik','Rusak','Perbaikan'] as $k)
                                                        <option {{ $r->kondisi == $k ? 'selected' : '' }}>
                                                            {{ $k }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Keterangan</label>
                                                <textarea name="keterangan"
                                                          class="form-control"
                                                          rows="2">{{ $r->keterangan }}</textarea>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data riwayat alat
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('riwayatAlat.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Riwayat Alat</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Alat</label>
                        <select name="alat_id" class="form-control" required>
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alat as $a)
                                <option value="{{ $a->id }}">
                                    {{ $a->nama_alat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal"
                               class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option>Peminjaman</option>
                            <option>Pengembalian</option>
                            <option>Perawatan</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option>Baik</option>
                            <option>Rusak</option>
                            <option>Perbaikan</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Opsional"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
