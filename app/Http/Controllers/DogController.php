<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $limit = $request->query('limit');
        $query = Dog::query();
        
        if ($limit && is_numeric($limit)) {
            $query->limit($limit);
        }
        
        $dogs = $query->get();
        return response()->json($dogs);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:50'
        ]);

        $data = $request->only(['nombre']);
        $dog = Dog::create($data);
        return response()->json($dog, 201);
    }

    public function show($id): JsonResponse
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Perro no encontrado'], 404);
        }
        return response()->json($dog);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:50'
        ]);

        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Perro no encontrado'], 404);
        }
        $dog->update($request->only(['nombre']));
        return response()->json($dog);
    }

    public function destroy($id): JsonResponse
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Perro no encontrado'], 404);
        }
        $dog->delete();
        return response()->json(null, 204);
    }
}
