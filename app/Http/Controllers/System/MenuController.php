<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();
        return view('Dashboard.Systems.Menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Dashboard.Systems.Menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name_menu' => 'required|string|min:3',
            'harga' => 'required|numeric|min_digits:3',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function() use ($request) {
                Menu::create($request->all());
            });
            return redirect()->route('menu.index')->with('success', 'menu berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal menambahkan menu: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
    */
    public function show(string $id)
    {
        $menu = Menu::find($id);
        if(!$menu){
            return redirect()->route('menu.index')->with('failed', 'menu tidak ditemukan');
        }
        return view('Dashboard.Systems.Menu.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::find($id);
        if(!$menu){
            return redirect()->route('menu.index')->with('failed', 'menu tidak ditemukan');
        }
        return view('Dashboard.Systems.Menu.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::find($id);
        if(!$menu){
            return redirect()->back()->with('failed', 'menu tidak ditemukan');
        }

        $validator = Validator::make($request->all(),[
            'name_menu' => 'required|string|min:3',
            'harga' => 'required|numeric|min_digits:3',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function() use ($menu, $request) {
                $menu->update($request->all());
            });
            return redirect()->route('menu.index')->with('success', 'menu berhasil diubah');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal mengubah menu: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::find($id);
        if(!$menu){
            return redirect()->back()->with('failed', 'menu tidak ditemukan');
        }
        
        try {
            DB::transaction(function() use ($menu) {
                $menu->delete();
            });
            return redirect()->route('menu.index')->with('success', 'menu berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal menghapus menu: ' . $e->getMessage());
        }
    }
}
