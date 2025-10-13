<?php

namespace App\Interfaces;

interface BaseInterface
{
    public function all($columns = array('*'), $relations = [], $paginate = null);

    public function create(array $data);

    public function update(array $data, $id, $attribute = "id");

    public function delete($id);

    public function find($id, $columns = array('*'), $relations = []);

    public function findBy($attribute, $value, $columns = array('*'), $relations = []);
}