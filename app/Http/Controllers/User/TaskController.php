<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Task';
        $tasks = Task::with('project')->get();
        return view('user.task.index', compact('tasks', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Task';
        $projects = Project::all();
        return view('user.task.create', compact('title', 'projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = ([
            'project_id' => 'required|exists:projects,id',
            'judul_task' => 'required|string|max:255',
            'deskripsi_task' => 'required|string',
            'status' => 'required|in:todo,progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Tambah Task Gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        try {
            DB::beginTransaction();

            $request['assigned_to'] = auth()->id();
            $task = Task::create($request->all());

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Tambah Task Berhasil',
                'data' => $task,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Tambah Task Gagal',
                'data' => '-',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $title = 'Edit Task';
        $projects = Project::all();
        return view('user.task.edit', compact('task', 'title', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $rules = ([
            'project_id' => 'required|exists:projects,id',
            'judul_task' => 'required|string|max:255',
            'deskripsi_task' => 'required|string',
            'status' => 'required|in:todo,progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Tambah Task Gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        try {
            DB::beginTransaction();

            $request['assigned_to'] = auth()->id();
            $task->update($request->all());
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Ubah Task Berhasil',
                'data' => $task,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Ubah Task Gagal',
                'data' => $task,
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        DB::beginTransaction();

        try {
            $task->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hapus Task Berhasil',
                'data' => '',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Hapus Task Gagal',
                'data' => '',
            ]);
        }
    }
}
