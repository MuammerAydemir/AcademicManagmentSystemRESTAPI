<?php

namespace App\Services\Abstracts;

use App\Services\Contracts\BaseServiceInterface;
use Illuminate\Validation\ValidationException;

abstract class BaseService implements BaseServiceInterface
{
    protected string $model;

    public function findAllObj()
    {
        return $this->model::all();
    }
    public function createObj(array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        return $this->model::create($data);
    }
    public function findObjByID(string $id)
    {
        return $this->model::findOrFail($id);
    }

    public function updateObj(string $id, array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        $object = $this->model::findOrFail($id);
        $object->update($data);
        return $object;
    }

    public function deleteObj(string $id)
    {
        $object = $this->model::findOrFail($id);
        $object->delete();
        return true;
    }
    public function getRelatedEntitiesByRelation(string $id,string $relation){
        $object = $this->model::findOrFail($id);
        $objects = $object->$relation;
        return $objects;
    }
}
