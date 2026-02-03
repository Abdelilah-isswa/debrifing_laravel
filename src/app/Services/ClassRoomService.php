<?php
namespace App\Services;

use App\Repositories\ClassRoomRepository;

class ClassRoomService
{
    protected $repository;

    public function __construct(ClassRoomRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createClass(array $data)
    {
        
        if(strlen($data['name']) < 3){
            throw new \Exception("Class name too short");
        }

        $class = $this->repository->create($data);

        return $class;
    }

    public function getAllClasses()
    {
        return $this->repository->all();
    }
}
