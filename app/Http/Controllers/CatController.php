<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatController extends Controller
{
    public function index()
    {
        $cats = DB::table('gatos')->get();
        return response()->json($cats);
    }

    public function store(Request $request)
    {
        $nombre = $request->input('nombre');
        DB::table('gatos')->insert(['nombre' => $nombre]);
        return response()->json(['message' => 'Gato creado'], 201);
    }
}