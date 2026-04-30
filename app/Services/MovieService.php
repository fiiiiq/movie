namespace App\Services;

use App\Repositories\Interfaces\MovieRepositoryInterface;

class MovieService
{
    protected $movieRepo;

    public function __construct(MovieRepositoryInterface $movieRepo)
    {
        $this->movieRepo = $movieRepo;
    }

    public function getAllMovies()
    {
        return $this->movieRepo->getAll();
    }

    public function createMovie($data)
    {
        return $this->movieRepo->create($data);
    }
}
