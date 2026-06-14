<?php

namespace App\Repositories\Interfaces;

use App\Models\sections;

interface SectionsRepositoryInterfaceInterFace{
    public function getAll();
    public function store(array $data);
    public function update(int $id, array $data);
    public function destroy(int $id);
}

