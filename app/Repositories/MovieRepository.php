<?php
namespace App\Repositories;

use App\Models\Category;
use App\Models\Movie;
use App\Repositories\Interfaces\MovieRepositoryInterface;

class MovieRepository implements MovieRepositoryInterface
{
    protected Movie $model;

    public function __construct(Movie $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with('category')->paginate(6);
    }

    public function getAllPaginated()
    {
        return $this->model->with('category')->paginate(6);
    }

    public function findById(int $id)
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $movie = $this->findById($id);
        $movie->update($data);
        return $movie;
    }

    public function delete(int $id): void
    {
        $movie = $this->findById($id);
        $movie->delete();
    }

    public function getAllCategories()
    {
        return Category::all();
    }
}
