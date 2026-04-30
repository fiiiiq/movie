<?php
namespace App\Http\Controllers;

use App\Services\MovieService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected MovieService $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index()
    {
        $movies = $this->movieService->getAllMovies();
        return view('homepage', compact('movies'));
    }

    public function show(int $id)
    {
        $movie = $this->movieService->findMovieById($id);
        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = $this->movieService->getAllCategories();
        return view('input', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul'       => 'required|string|max:255',
            'category_id' => 'required',
            'sinopsis'    => 'required|string',
            'tahun'       => 'required|integer',
            'pemain'      => 'required|string',
            'foto_sampul' => 'nullable|image',
        ]);

        $this->movieService->createMovie($validatedData);
        return redirect()->route('movies.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $movie = $this->movieService->findMovieById($id);
        $categories = $this->movieService->getAllCategories();
        return view('form-edit', compact('movie', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'judul'       => 'required|string|max:255',
            'category_id' => 'required',
            'sinopsis'    => 'required|string',
            'tahun'       => 'required|integer',
            'pemain'      => 'required|string',
            'foto_sampul' => 'nullable|image',
        ]);

        $this->movieService->updateMovie($id, $validatedData);
        return redirect()->route('movies.index')->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->movieService->deleteMovie($id);
        return redirect()->route('movies.index')->with('success', 'Film berhasil dihapus.');
    }
}
