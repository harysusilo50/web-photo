@extends('layout.app')
@section('title', 'Edit Data Paket')
@section('content')
    <div class="card mb-4">
        <!-- Card Body -->
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"> <i class="ti ti-edit"></i> Edit Data Paket </h5>
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.paket.update', $data->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-form-label" for="nama" style="font-weight: 500">Nama Paket</label>
                            <input type="text" name="nama" class="form-control" id="nama"
                                value="{{ old('nama', $data->nama) }}" placeholder="Contoh: Paket Wedding A" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-form-label" for="harga" style="font-weight: 500">Harga</label>
                            <input type="number" name="harga" class="form-control" id="harga"
                                value="{{ old('harga', $data->harga) }}" placeholder="Contoh: 1500000" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="col-form-label" for="deskripsi" style="font-weight: 500">Deskripsi Paket</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10" required>{{ old('deskripsi', $data->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="col-form-label" style="font-weight: 500">Gambar Paket</label>

                            <!-- Menampilkan gambar saat ini -->
                            <div id="current-image-container" class="mb-2">
                                <img src="{{ $data->format_img }}" alt="{{ $data->nama }}" class="img-fluid rounded mb-2"
                                    style="max-width: 300px; max-height: 300px; object-fit: cover;">
                            </div>

                            <!-- Form upload (disembunyikan) -->
                            <div id="upload-image-container" style="display: none;">
                                @include('components.upload_image.html', ['data' => $data->format_img])
                                <textarea id="image-dropify-send" class="d-none" name="img"></textarea>
                            </div>

                            <button type="button" id="toggle-image-btn" class="btn btn-info btn-sm">Ubah Gambar</button>
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="form-group col-12 text-center my-4">
                    <a href="{{ route('admin.paket.index') }}" class="btn btn-light text-danger">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    @include('components.upload_image.js')
    <script>
        CKEDITOR.replace('deskripsi');

         $(document).ready(function() {
            $('#toggle-image-btn').on('click', function() {
                // Toggle visibility of containers
                $('#current-image-container').toggle();
                $('#upload-image-container').toggle();

                // Change button text and class
                if ($('#upload-image-container').is(':visible')) {
                    $(this).text('Batal Ubah').removeClass('btn-info').addClass('btn-warning');
                } else {
                    $(this).text('Ubah Gambar').removeClass('btn-warning').addClass('btn-info');
                    // Clear the file input if user cancels
                    var drEvent = $('.dropify').dropify();
                    drEvent = drEvent.data('dropify');
                    drEvent.resetPreview();
                    drEvent.clearElement();
                    $('#image-dropify-send').val(''); // Clear the textarea
                }
            });
        });
    </script>
@endsection
