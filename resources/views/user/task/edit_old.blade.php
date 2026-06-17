<div class="modal fade" role="dialog" id="modal_show" tabindex="-1" aria-labelledby="modal_show_label" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('user.task.update', $task->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="project_id" class="form-label">Nama Project</label>
                        <select class="form-control @error('project_id') is-invalid @enderror" id="project_id"
                            name="project_id" required>
                            <option value="">Pilih Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ old('project_id') == $project->id || $task->project_id == $project->id ? 'selected' : '' }}>
                                    {{ $project->nama_project }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error name="project_id" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="judul_task" class="form-label">Judul Task</label>
                        <input type="text" class="form-control @error('judul_task') is-invalid @enderror"
                            id="judul_task" name="judul_task" value="{{ old('judul_task') ?? $task->judul_task }}"
                            required>
                        <x-input-error name="judul_task" />
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_task" class="form-label">Deskripsi Task</label>
                        <textarea class="form-control @error('deskripsi_task') is-invalid @enderror" id="deskripsi_task" name="deskripsi_task"
                            rows="3" required>{{ old('deskripsi_task') ?? $task->deskripsi_task }}</textarea>
                        <x-input-error name="deskripsi_task" />
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror"
                            required>
                            <option value="">Pilih Status</option>
                            <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>Todo
                            </option>
                            <option value="progress" {{ $task->status === 'progress' ? 'selected' : '' }}>Progress
                            </option>
                            <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Done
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
