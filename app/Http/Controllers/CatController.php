<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit');
        $query = DB::table('gatos');
        
        if ($limit && is_numeric($limit)) {
            $query->limit($limit);
        }
        
        $cats = $query->get();
        return response()->json($cats);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50'
        ]);

        $nombre = $request->input('nombre');
        $id = DB::table('gatos')->insertGetId(['nombre' => $nombre]);
        
        $cat = DB::table('gatos')->where('id', $id)->first();
        return response()->json($cat, 201);
    }

    public function show($id)
    {
        $cat = DB::table('gatos')->where('id', $id)->first();
        
        if (!$cat) {
            return response()->json(['message' => 'Gato no encontrado'], 404);
        }
        
        return response()->json($cat);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:50'
        ]);

        $cat = DB::table('gatos')->where('id', $id)->first();
        
        if (!$cat) {
            return response()->json(['message' => 'Gato no encontrado'], 404);
        }
        
        $nombre = $request->input('nombre');
        DB::table('gatos')->where('id', $id)->update(['nombre' => $nombre]);
        
        $updatedCat = DB::table('gatos')->where('id', $id)->first();
        return response()->json($updatedCat);
    }

    public function destroy($id)
    {
        $cat = DB::table('gatos')->where('id', $id)->first();
        
        if (!$cat) {
            return response()->json(['message' => 'Gato no encontrado'], 404);
        }
        
        DB::table('gatos')->where('id', $id)->delete();
        return response()->json(null, 204);
    }
}
