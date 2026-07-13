@extends('layout.app')
@section('title', 'Data Paket')
@section('content')
    <div class="card mb-4 col-12">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"> <i class="ti ti-box"></i> Daftar Paket </h5>
            <div class="d-lg-flex justify-content-lg-end mb-3 d-block">
                <div class="my-2">
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('admin.paket.create') }}" class="btn btn-primary btn-sm">
                            Tambah Data
                            <i class="ti ti-plus"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle" cellspacing="0" id="myTable">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td style="width:5%">
                                    {{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $item->format_img }}" alt="{{ $item->nama }}" width="100">
                                </td>
                                <td>
                                    {{ $item->nama }}
                                </td>
                                <td>
                                    Rp. {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td style="white-space: pre-wrap; word-wrap: break-word;">
                                    {!! $item->deskripsi !!}
                                </td>
                                <td style="width: 10%">
                                    <div class="d-flex flex-column">
                                        <a class="btn btn-success btn-sm m-1"
                                            href="{{ route('admin.paket.edit', $item->id) }}">
                                            Edit <i class="ti ti-edit ms-2"></i>
                                        </a>
                                        @if (Auth::user()->role == 'admin')
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-danger btn-sm m-1" data-bs-toggle="modal"
                                                data-bs-target="#model_delete{{ $item->id }}">
                                                Hapus <i class="ti ti-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                    @if (Auth::user()->role == 'admin')
                                        <!-- Modal -->
                                        <div class="modal fade" id="model_delete{{ $item->id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="modelTitleId" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.paket.destroy', $item->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title">Peringatan!</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body border-0">
                                                            Apakah anda yakin ingin menghapus data ini?
                                                        </div>
                                                        <div class="modal-footer d-flex justify-content-center border-0">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endsection
