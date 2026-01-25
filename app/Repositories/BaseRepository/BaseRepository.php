<?php

namespace App\Repositories\BaseRepository;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @template TModel of Model
 * @implements BaseRepositoryInterface<TModel>
 */
abstract class BaseRepository implements BaseRepositoryInterface{
    /** @var TModel */
    protected Model $model;

    /**
     * @param   TModel   $model
     */
    public function __construct(Model $model){
        $this->model = $model;
    }

    /**
     * @inheritDoc
     */
    public function find(int $id): ?Model{
        return $this->model->find($id);
    }

    /**
     * @inheritDoc
     */
    public function findOrFail(int $id): Model{
        return $this->model->findOrFail($id);
    }

    /**
     * @inheritDoc
     */
    public function all(): Collection{
        return $this->model->all();
    }

    /**
     * @inheritDoc
     */
    public function create(array $attributes): Model{
        return $this->model->create($attributes);
    }

    /**
     * @inheritDoc
     */
    public function update(Model $model, array $attributes): Model{
        $model->update($attributes);

        return $model->fresh();
    }

    /**
     * @inheritDoc
     */
    public function delete(Model $model): bool{
        return $model->delete();
    }

    /**
     * @inheritDoc
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator{
        return $this->model->paginate($perPage);
    }

    /**
     * @inheritDoc
     */
    public function findBy(string $column, mixed $value): ?Model{
        return $this->model->where($column, $value)->first();
    }

    /**
     * @inheritDoc
     */
    public function findAllBy(string $column, mixed $value): Collection{
        return $this->model->where($column, $value)->get();
    }
}
