<?php

namespace App\Repositories;

use App\Models\products;
use App\Repositories\Interfaces\ProductRepositoryInterfaceInterFace;

class productRepository implements ProductRepositoryInterfaceInterFace{

     public function getAll()
    {
        return products::with('section')->get();
    }

     public function store(array $data)
    {
        return products::create($data);
    }

    public function update(int $id, array $data)
    {
        $product = products::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function destroy(int $id)
    {
        $product = products::findOrFail($id);
        $product->delete();
        return $product;
    }


}

