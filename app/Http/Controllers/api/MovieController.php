<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class MovieController extends Controller
{

    public function index(): JsonResponse
    {
        $user = auth()->user();
        $movie = $user->movies();
        return response()->json([
            'status' => 'success',
            'data' => $movie
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $movie = Movie::where('title', $request->name)->first();
        if (!$movie) {
            return response()->json([
                'message' => 'movie not found'
            ], 404);
        }
        $user =User::find(auth()->user()->id);
        $user->movies()->attach($movie->id);
        return response()->json([
            'status' => 'success',
            'message' => 'movie added to watchlist',
            'data' => $movie
        ], 201);
    }


    public function show($id): JsonResponse
    {
        $movie = Movie::where('id', $id)->whereHas('watchLists', function ($query) {
            $query->where('user_id', auth()->user()->id);
        })->first();
        if (!$movie) {
            return response()->json([
                'message' => 'Movie not found'
            ], 404);
        }
        return response()->json([
            'status' => 'success',
            'data' => $movie
        ]);

    }


    public function update(Request $request, $id): JsonResponse
    {
        $movie = Movie::where('id', $id)->whereHas('watchLists', function ($query) {
            $query->where('user_id', auth()->user()->id);
        })->first();
        if (!$movie) {
            return response()->json([
                'message' => 'Movie not found'
            ], 404);
        }
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);


        $movie->update($validated);


        return response()->json([
            'status' => 'success',
            'message' => 'movie updated',
            'data' => $movie
        ]);
    }


    public function destroy($id, Request $request): JsonResponse
    {
        $movie = Movie::where('name', $request->name)->first();
        if (!$movie) {
            return response()->json([
                'message' => 'movie not found'
            ], 404);
        }
        $user =User::find(auth()->user()->id);

        $user->movies()->detach($movie->id);


        return response()->json([
            'status' => 'success',
            'message' => 'movie detached from watchlist',
            'data' => $movie
        ]);
    }

}
