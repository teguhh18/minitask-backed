<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        return response()->json([
            'success' => true,
            'message' => 'Berhasil',
            'data' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Project';
        return view('admin.project.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = ([
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'deadline' => 'required|date',
            'status' => 'required|in:pending,on_progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Tambah Project Gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        DB::beginTransaction();
        try {
            $project = Project::create($request->all());
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Tambah Project Berhasil',
                'data' => $project,
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Tambah Project Gagal',
                'data' => '',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $title = 'Detail Project';
        return view('admin.project.show', compact('project', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $title = 'Ubah Project : ' . $project->nama_project;
        return view('admin.project.edit', compact('project', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $rules = ([
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'deadline' => 'required|date',
            'status' => 'required|in:pending,on_progress,done',
        ]);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Ubah Project Gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        DB::beginTransaction();
        try {
            $project->update($request->all());
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Ubah Project Berhasil',
                'data' => $project,
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Ubah Project Gagal',
                'data' => '',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        DB::beginTransaction();

        try {
            $project->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hapus Project Berhasil',
                'data' => '',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Hapus Project Gagal',
                'data' => '',
            ]);
        }
    }

    public function modalDelete($id)
    {
        $project = Project::find($id);
        $title = 'Hapus Project - ' . $project->nama_project . '?';
        $view = view('admin.project.delete', compact('title', 'project'))->render();
        return response()->json([
            'success' => true,
            'html' => $view
        ]);
    }
}
