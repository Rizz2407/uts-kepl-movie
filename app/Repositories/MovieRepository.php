<?php

namespace App\Repositories;

use App\Models\Movie;
use App\Models\Category;
use App\Interfaces\MovieRepositoryInterface;

class MovieRepository implements MovieRepositoryInterface
{
    public function getMovies($search = null)
    {
        $query = Movie::orderBy('id', 'desc');

        if ($search) {
            $query->where('judul', 'like', "%$search%")
                  ->orWhere('sinopsis', 'like', "%$search%");
        }

        return $query->paginate(6)->withQueryString();
    }

    public function findById($id)
    {
        return Movie::findOrFail($id);
    }

    public function getMovieData()
    {
        return Movie::orderBy('id', 'desc')->paginate(10);
    }

    public function getAllCategories()
    {
        return Category::all();
    }

    public function create(array $data)
    {
        return Movie::create($data);
    }

    public function update($id, array $data)
    {
        $movie = Movie::findOrFail($id);
        return $movie->update($data);
    }

    public function delete($id)
    {
        $movie = Movie::findOrFail($id);
        return $movie->delete();
    }
}