<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Interfaces\MovieRepositoryInterface;

class MovieService
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function getMovies($search = null)
    {
        return $this->movieRepository->getMovies($search);
    }

    public function getMovieById($id)
    {
        return $this->movieRepository->findById($id);
    }

    public function getAllCategories()
    {
        return $this->movieRepository->getAllCategories();
    }

    public function getMovieData()
    {
        return $this->movieRepository->getMovieData();
    }

    public function storeMovie($validated, $request)
    {
        $fileName = Str::uuid() . '.jpg';

        $request->file('foto_sampul')
                ->move(public_path('images'), $fileName);

        $validated['foto_sampul'] = $fileName;

        return $this->movieRepository->create($validated);
    }

    public function updateMovie($id, $request)
    {
        $movie = $this->movieRepository->findById($id);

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

        return $this->movieRepository->update($id, $data);
    }

    public function deleteMovie($id)
    {
        $movie = $this->movieRepository->findById($id);

        if (File::exists(public_path('images/' . $movie->foto_sampul))) {
            File::delete(public_path('images/' . $movie->foto_sampul));
        }

        return $this->movieRepository->delete($id);
    }
}