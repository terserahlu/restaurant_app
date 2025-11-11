<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mejas = Meja::all();
        return view('Dashboard.Systems.Meja.index', compact('mejas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Dashboard.Systems.Meja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'nomer_meja' => 'required|string|min:1',
            'kursi' => 'required|in:2,4,6,8',
            'status' => 'required|in:tersedia,tidak_tersedia',
            'grid_x' => 'nullable|integer|min:0|max:24',
            'grid_y' => 'nullable|integer|min:0|max:24',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function() use ($request) {
                // Prevent duplicate placement
                if ($request->filled(['grid_x','grid_y'])) {
                    $exists = Meja::where('grid_x', $request->grid_x)
                        ->where('grid_y', $request->grid_y)
                        ->exists();
                    if ($exists) {
                        throw new \Exception('Posisi grid sudah terisi');
                    }
                }

                Meja::create($request->only(['nomer_meja','kursi','status','grid_x','grid_y']));
            });
            return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', $e->getMessage())->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $meja = Meja::find($id);
        if(!$meja){
            return redirect()->back()->with('failed', 'meja tidak ditemukan');
        }

        if($meja->status === Meja::STATUS_DIISI){
            return redirect()->back()->with('failed', 'Tidak dapat mengedit meja yang sedang digunakan');
        }

        $validator = Validator::make($request->all(),[
            'kursi' => 'required|in:2,4,6,8',
            'status' => 'required|in:tersedia,tidak_tersedia,diisi',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function() use ($meja, $request) {
                $meja->update($request->only(['kursi','status']));
            });
            return redirect()->route('meja.index')->with('success', 'Meja berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal memperbarui meja: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update meja position (grid only)
     */
    public function updatePosition(Request $request, string $id)
    {
        $meja = Meja::find($id);
        if(!$meja){
            return response()->json(['message' => 'Meja tidak ditemukan'], 404);
        }

        $data = Validator::make($request->all(), [
            'grid_x' => 'required|integer|min:0|max:24',
            'grid_y' => 'required|integer|min:0|max:24',
        ])->validate();

        try {
            DB::transaction(function() use ($meja, $data) {
                $conflict = Meja::where('id','!=',$meja->id)
                    ->where('grid_x', $data['grid_x'])
                    ->where('grid_y', $data['grid_y'])
                    ->exists();
                if ($conflict) {
                    throw new \Exception('Posisi grid sudah terisi');
                }

                $meja->update($data);
            });
            return response()->json(['message' => 'Posisi meja diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $meja = Meja::find($id);
        if(!$meja){
            return redirect()->back()->with('failed', 'meja tidak ditemukan');
        }

        // Prevent deleting occupied tables
        if($meja->status === Meja::STATUS_DIISI){
            return redirect()->back()->with('failed', 'Tidak dapat menghapus meja yang sedang digunakan');
        }

        try {
            DB::transaction(function() use ($meja) {
                $meja->delete();
            });
            return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal menghapus meja: ' . $e->getMessage());
        }
    }
}
