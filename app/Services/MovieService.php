<?php
namespace App\Services;

use App\Repositories\Interfaces\MovieRepositoryInterface;

class MovieService
{
    protected MovieRepositoryInterface $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function getAllMovies()
    {
        return $this->movieRepository->getAll();
    }

    public function findMovieById(int $id)
    {
        return $this->movieRepository->findById($id);
    }

    public function createMovie(array $data)
    {
        return $this->movieRepository->create($data);
    }

    public function updateMovie(int $id, array $data)
    {
        return $this->movieRepository->update($id, $data);
    }

    public function deleteMovie(int $id): void
    {
        $this->movieRepository->delete($id);
    }

    public function getAllCategories()
    {
        return $this->movieRepository->getAllCategories();
    }
}
