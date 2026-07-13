<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Project, Task};
use Illuminate\Support\Facades\{DB, Validator};
use Illuminate\Http\Exceptions\HttpResponseException;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan.',
                'data' => null,
            ], 404);
        }
        $tasks = Task::with(['project:id,nama_project', 'user:id,name'])->where('project_id', $id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Berhasil',
            'data' => $tasks,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $rules = ([
            'judul_task' => 'required|string|max:255',
            'deskripsi_task' => 'required|string|max:255',
            'status' => 'required|in:todo,progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Tambah Task Gagal',
                'data' => $validator->errors(),
            ], 400);
        }
        DB::beginTransaction();
        try {
            $task = Task::create([
                'project_id' => $id,
                'judul_task' => $request->judul_task,
                'deskripsi_task' => $request->deskripsi_task,
                'assigned_to' => auth()->user()->id,
                'status' => $request->status,
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Tambah Task Berhasil',
                'data' => $task,
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Tambah Task Gagal: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $task = Task::with(['project:id,nama_project', 'user:id,name'])->find($id);
        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task tidak ditemukan.',
                'data' => null,
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Berhasil',
            'data' => $task,
        ], 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $task = Task::with('project')->find($id);
        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $this->isOwner($task);

        $rules = ([
            'judul_task' => 'required|string|max:255',
            'deskripsi_task' => 'required|string|max:255',
            'status' => 'required|in:todo,progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Update Task Gagal',
                'data' => $validator->errors(),
            ], 400);
        }

        DB::beginTransaction();
        try {
            $task->update([
                'judul_task' => $request->judul_task,
                'deskripsi_task' => $request->deskripsi_task,
                'status' => $request->status,
            ]);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Update Task Berhasil',
                'data' => $task,
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Update Task Gagal: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $this->isOwner($task);

        DB::beginTransaction();
        try {
            $task->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Task berhasil dihapus.',
                'data' => null,
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Hapus Task Gagal: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    public function isOwner($task)
    {
        if (auth()->user()->id !== $task->assigned_to) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Owner Task yang dapat mengakses.',
                'data' => null,
            ], 403));
        }
    }
}
