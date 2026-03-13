<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Lista;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListaController extends Controller
{
    public function index(): JsonResponse
    {
        $list = Lista::All();
        return response()->json([
            'status' => 'success',
            'data' => $list
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);


        $list = Lista::create($validated);


        return response()->json([
            'status' => 'success',
            'message' => 'list created',
            'data' => $list
        ], 201);
    }


    public function show($id): JsonResponse
    {
        $list = Lista::where('id', $id)->where('user_id', auth()->user()->id)->first();
        if (!$list) {
            return response()->json([
                'message' => 'list not found'
            ], 404);
        }
        return response()->json([
            'status' => 'success',
            'data' => $list
        ]);

    }


    public function update(Request $request, $id): JsonResponse
    {
        $list = Lista::where('id', $id)->where('user_id', auth()->user()->id)->first();
        if (!$list) {
            return response()->json([
                'message' => 'Movie not found'
            ], 404);
        }
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);


        $list->update($validated);


        return response()->json([
            'status' => 'success',
            'message' => 'list updated',
            'data' => $list
        ]);
    }


    public function destroy($id): JsonResponse
    {
        $list = Lista::where('id', $id)->where('user_id', auth()->user()->id)->first();
        if (!$list) {
            return response()->json([
                'message' => 'list not found'
            ], 404);
        }
        $list->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'movie deleted'
        ]);
    }

    public function addMovies($id, Request $request): JsonResponse
    {
        $list = Lista::where('id', $id)->first();
        if (!$list) {
            return response()->json([
                'message' => 'list not found'
            ], 404);
        }
        $movie = Movie::where('name', $list->name)->first();
        if (!$movie) {
            return response()->json([
                'message' => 'movie not found'
            ], 404);
        }

        $list->movies()->attach($movie->id);
        return response()->json([
            'status' => 'success',
            'message' => 'movie added'
        ]);

    }
}
