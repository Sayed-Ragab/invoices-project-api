<?php


namespace App\Services;

use App\Models\products;
use App\Repositories\Interfaces\ProductRepositoryInterfaceInterFace;
use Illuminate\Support\Facades\DB;

class productServes{
       public function __construct(
        protected ProductRepositoryInterfaceInterFace $productRepository
    ) {}

    public function getAll()
    {
        return $this->productRepository->getAll();
    }

     public function store(array $data)
    {
        return $this->productRepository->store($data);
    }

   public function update(int $id, array $data)
    {
        return $this->productRepository->update($id, $data);
    }

    public function destroy(int $id)
    {
        return $this->productRepository->destroy($id);
    }



}