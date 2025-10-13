<?php

namespace App\Services;

use App\Interfaces\BaseInterface;
use Illuminate\Database\Eloquent\Model;

class BaseService implements BaseInterface
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all($columns = array('*'), $relations = [], $paginate = null)
    {
        $query = $this->model->with($relations)->select($columns);
        return $paginate ? $query->paginate($paginate) : $query->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(array $data, $id, $attribute = "id")
    {
        $record = $this->model->where($attribute, $id)->first();
        if ($record) {
            $record->update($data);
            return $record;
        }
        return null;
    }

    public function delete($id)
    {
        return $this->model->destroy($id);
    }

    public function find($id, $columns = array('*'), $relations = [])
    {
        return $this->model->with($relations)->select($columns)->find($id);
    }

    public function findBy($attribute, $value, $columns = array('*'), $relations = [])
    {
        return $this->model->with($relations)->select($columns)->where($attribute, $value)->first();
    }
}