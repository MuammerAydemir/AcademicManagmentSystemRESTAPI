<?php
namespace App\Services\Contracts;

interface BaseServiceInterface
{
    public function createObj(array $data);
    public function updateObj(string $id, array $data);
    public function deleteObj(string $id);
    public function findObjByID(string $id);
    public function findAllObj();
}
