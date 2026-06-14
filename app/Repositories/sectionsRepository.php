<?php

namespace App\Repositories;
use App\Models\sections;
use App\Repositories\Interfaces\sectionsInterFace;
use App\Repositories\Interfaces\SectionsRepositoryInterfaceInterFace;

class sectionsRepository implements SectionsRepositoryInterfaceInterFace{

    public function getAll()
    {
        return sections::all();
    }

      public function store(array $data)
    {
        return sections::create($data);
    }

    public function update(int $id, array $data)
    {
        $section = sections::findOrFail($id);
        $section->update($data);
        return $section;
    }

    public function destroy(int $id)
    {
        $section = sections::findOrFail($id);
        $section->delete();
        return $section;
    }


}
