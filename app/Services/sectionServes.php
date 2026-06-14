<?php

namespace App\Services;

use App\Models\sections;
use App\Repositories\Interfaces\SectionsRepositoryInterfaceInterFace;

class SectionServes
{
    public function __construct(
        protected SectionsRepositoryInterfaceInterFace $sectionRepository
    ) {}

       public function getAll()
    {
        return $this->sectionRepository->getAll();
    }

    public function store(array $data)
    {
        return $this->sectionRepository->store($data);
    }

    public function update(int $id, array $data)
    {
        return $this->sectionRepository->update($id, $data);
    }

    public function destroy(int $id)
    {
        return $this->sectionRepository->destroy($id);
    }
}

