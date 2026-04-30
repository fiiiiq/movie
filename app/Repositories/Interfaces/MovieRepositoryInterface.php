namespace App\Repositories\Interfaces;

interface MovieRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function create(array $data);
}
