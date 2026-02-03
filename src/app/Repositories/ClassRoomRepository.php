<?php
namespace App\Repositories;

use App\Models\ClassRoom;

class ClassRoomRepository
{
    public function all()
    {
        return ClassRoom::all();
    }

    public function create(array $data)
    {
        return ClassRoom::create($data);
    }

    public function find(int $id)
    {
        return ClassRoom::findOrFail($id);
    }
}
