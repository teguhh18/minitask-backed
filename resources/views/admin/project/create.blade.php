@extends('layouts.app')
@section('content')
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Tambah Project</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.project.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_project" class="form-label">Nama Project</label>
                            <input type="text" class="form-control" id="nama_project" name="nama_project" required>
                            <x-input-error name="nama_project" />

                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3"
                                required>{{ old('deskripsi') }}</textarea>
                            <x-input-error name="deskripsi" />
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="deadline" class="form-label required">Deadline</label>
                                <input type="datetime-local" name="deadline" id="deadline"
                                    class="form-control form-control-sm" required value="{{ old('deadline') }}">
                                <x-input-error name="deadline" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Pilih Status</option>
                                    <option value="pending">Pending
                                    </option>
                                    <option value="on_progress">On Progress
                                    </option>
                                    <option value="done">Done
                                    </option>
                                </select>
                                <x-input-error name="status" />
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <!--end::Container-->
    </div>
    <!--end::App Content-->
@endsection
