<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DogController extends Controller
{
    public function index(): JsonResponse
    {
        $dogs = Dog::all();
        return response()->json($dogs);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->only(['nombre']); // Solo permite 'nombre'
        $dog = Dog::create($data);
        return response()->json($dog, 201);
    }

    public function show($id): JsonResponse
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Dog not found'], 404);
        }
        return response()->json($dog);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Dog not found'], 404);
        }
        $dog->update($request->only(['nombre'])); // Solo permite actualizar 'nombre'
        return response()->json($dog);
    }

    public function destroy($id): JsonResponse
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['message' => 'Dog not found'], 404);
        }
        $dog->delete();
        return response()->json(null, 204);
    }
}