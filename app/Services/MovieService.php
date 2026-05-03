<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MovieService
{
    public function getMovies($search = null)
    {
        $query = Movie::latest();

        if ($search) {
            $query->where('judul', 'like', "%$search%")
                ->orWhere('sinopsis', 'like', "%$search%");
        }

        return $query->paginate(6)->withQueryString();
    }

    public function getMovieById($id)
    {
        return Movie::findOrFail($id);
    }

    public function getAllCategories()
    {
        return Category::all();
    }

    public function getMovieData()
    {
        return Movie::latest()->paginate(10);
    }

    public function storeMovie($validated, $request)
    {
        $fileName = Str::uuid() . '.jpg';

        $request->file('foto_sampul')
                ->move(public_path('images'), $fileName);

        Movie::create([
            'judul' => $validated['judul'],
            'category_id' => $validated['category_id'],
            'sinopsis' => $validated['sinopsis'],
            'tahun' => $validated['tahun'],
            'pemain' => $validated['pemain'],
            'foto_sampul' => $fileName,
        ]);
    }

    public function updateMovie($id, $request)
    {
        $movie = Movie::findOrFail($id);

        $data = [
            'judul' => $request->judul,
            'category_id' => $request->category_id,
            'sinopsis' => $request->sinopsis,
            'tahun' => $request->tahun,
            'pemain' => $request->pemain,
        ];

        if ($request->hasFile('foto_sampul')) {

            if (File::exists(public_path('images/' . $movie->foto_sampul))) {
                File::delete(public_path('images/' . $movie->foto_sampul));
            }

            $fileName = Str::uuid() . '.' .
                $request->file('foto_sampul')->getClientOriginalExtension();

            $request->file('foto_sampul')
                    ->move(public_path('images'), $fileName);

            $data['foto_sampul'] = $fileName;
        }

        $movie->update($data);
    }

    public function deleteMovie($id)
    {
        $movie = Movie::findOrFail($id);

        if (File::exists(public_path('images/' . $movie->foto_sampul))) {
            File::delete(public_path('images/' . $movie->foto_sampul));
        }

        $movie->delete();
    }
}