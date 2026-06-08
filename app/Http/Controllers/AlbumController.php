<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;

class AlbumController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    public function index()
    {
        $albums = Auth::user()
            ->albums()
            ->withCount('photos')
            ->latest()
            ->get();

        return view('albums.index', compact('albums'));
    }

    public function show(Album $album)
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $album->load('photos');

        return view('albums.show', compact('album'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        Auth::user()->albums()->create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('albums.index')
            ->with('success', 'Álbum creado.');
    }

    public function destroy(Album $album)
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $album->delete();

        return back()->with('success', 'Álbum eliminado.');
    }
}