@extends('layouts.app')
@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                </div>
                <div class="card-body">
                    <p><strong>Nama Project:</strong> {{ $project->nama_project }}</p>
                    <p><strong>Deskripsi:</strong> {{ $project->deskripsi }}</p>
                    <p><strong>Deadline:</strong> {{ $project->deadline }}</p>
                    <p><strong>Status:</strong> {{ $project->status }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
