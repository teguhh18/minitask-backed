<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Validator};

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
        ], 200);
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
            ], 400);
        }

        DB::beginTransaction();
        try {
            $project = Project::create([
                'nama_project' => $request->nama_project,
                'deskripsi' => $request->deskripsi,
                'deadline' => date('Y-m-d H:i:s', strtotime($request->deadline)),
                'status' => $request->status,
            ]);
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Tambah Project Berhasil',
                'data' => $project,
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Tambah Project Gagal: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $project = Project::find($id);
        if ($project) {
            return response()->json([
                'success' => true,
                'message' => 'Berhasil',
                'data' => $project,
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal, Project tidak ditemukan',
                'data' => null,
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal, Project tidak ditemukan',
                'data' => null,
            ], 404);
        }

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
            ], 400);
        }

        DB::beginTransaction();
        try {
            $project->update([
                'nama_project' => $request->nama_project,
                'deskripsi' => $request->deskripsi,
                'deadline' => date('Y-m-d H:i:s', strtotime($request->deadline)),
                'status' => $request->status,
            ]);
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Ubah Project Berhasil',
                'data' => $project,
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Ubah Project Gagal: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal, Project tidak ditemukan',
                'data' => null,
            ], 404);
        }

        DB::beginTransaction();

        try {
            $project->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hapus Project Berhasil',
                'data' => null,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Hapus Project Gagal: ' . $e->getMessage(),
                'data' => $project,
            ], 500);
        }
    }
}
