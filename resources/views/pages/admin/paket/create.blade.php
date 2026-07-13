@extends('layout.app')
@section('title', 'Tambah Data Paket')
@section('content')
    <div class="card mb-4">
        <!-- Card Body -->
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"> <i class="ti ti-box"></i> Tambah Data Paket </h5>
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.paket.store') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-form-label" for="nama" style="font-weight: 500">Nama Paket</label>
                            <input type="text" name="nama" class="form-control" id="nama" value="{{ old('nama') }}" placeholder="Contoh: Paket Wedding A" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-form-label" for="harga" style="font-weight: 500">Harga</label>
                            <input type="number" name="harga" class="form-control" id="harga" value="{{ old('harga') }}" placeholder="Contoh: 1500000" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="col-form-label" for="deskripsi" style="font-weight: 500">Deskripsi Paket</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10" required>{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>
               <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="image-dropify" class="col-form-label" style="font-weight: 500">Thumbnail</label>
                            <div class="form-group">
                                @include('components.upload_image.html')
                            </div>
                            <textarea id="image-dropify-send" class="d-none" name="img" required></textarea>
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="form-group col-12 text-center my-4">
                    <a href="{{ route('admin.paket.index') }}" class="btn btn-light text-danger">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
@include('components.upload_image.js')
    <script>
        CKEDITOR.replace('deskripsi');
    </script>
@endsection