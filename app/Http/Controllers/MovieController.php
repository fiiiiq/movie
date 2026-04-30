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
        return view('movies.index', compact('movies'));
    }

    public function show(int $id)
    {
        $movie = $this->movieService->findMovieById($id);
        return view('movies.show', compact('movie'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'genre'        => 'required|string',
            'release_year' => 'required|integer',
            'description'  => 'nullable|string',
        ]);

        $this->movieService->createMovie($validatedData);
        return redirect()->route('movies.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $movie = $this->movieService->findMovieById($id);
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'genre'        => 'required|string',
            'release_year' => 'required|integer',
            'description'  => 'nullable|string',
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
