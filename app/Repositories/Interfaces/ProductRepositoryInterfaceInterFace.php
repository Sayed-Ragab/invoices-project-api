<?php

namespace App\Repositories\Interfaces;
use App\Models\products;

interface ProductRepositoryInterfaceInterFace{

 public function getAll();
    public function store(array $data);
    public function update(int $id, array $data);
    public function destroy(int $id);
}