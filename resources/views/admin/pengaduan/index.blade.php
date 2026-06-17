@extends('layouts.app')
@section('content')
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Data Pengaduan</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered" id="datatables">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->user->name ?? 'User tidak tersedia' }}</td>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ $item->kategoriPengaduan->nama_kategori ?? 'Kategori tidak tersedia' }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Pengaduan"
                                                width="100">
                                        @else
                                            <p>Foto tidak tersedia</p>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="javascript:;" data-url="{{ route('admin.pengaduan.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning btn-edit"><i class="bi bi-pencil-square"></i></a>

                                        <a href="{{ route('admin.pengaduan.show', $item->id) }}"
                                            class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="javascript:;" data-url="{{ route('admin.pengaduan.show', $item->id) }}"
                                            class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <!--end::Container-->
    </div>
    <!--end::App Content-->
    <div id="tempat-modal"></div>
@endsection

@push('js')
    <script>
        setTimeout(function() {
            document.getElementById('respon').innerHTML = '';
        }, 3000);
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on("click", ".btn-delete", function() {
                var url = $(this).attr("data-url");
                $.ajax({
                        method: "GET",
                        url: url,
                    })
                    .done(function(data) {
                        $('#tempat-modal').html(data.html);
                        $('#modal_show').modal('show');
                    })
            })

            $(document).on("click", ".btn-edit", function() {
                var url = $(this).attr("data-url");
                console.log(url);
                $.ajax({
                        method: "GET",
                        url: url,
                    })
                    .done(function(data) {
                        $('#tempat-modal').html(data.html);
                        $('#modal_show').modal('show');
                    })
            })
        });
    </script>
@endpush
