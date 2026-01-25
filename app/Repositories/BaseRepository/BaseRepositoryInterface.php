<?php

namespace App\Repositories\BaseRepository;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @template TModel of Model
 */
interface BaseRepositoryInterface{
    /**
     * Find a model by its primary key.
     *
     * @param   int   $id
     *
     * @return TModel|null
     */
    public function find(int $id): ?Model;

    /**
     * Find a model by its primary key or throw an exception.
     *
     * @param   int   $id
     *
     * @return TModel
     */
    public function findOrFail(int $id): Model;

    /**
     * Get all models.
     *
     * @return Collection<int, TModel>
     */
    public function all(): Collection;

    /**
     * Create a new model.
     *
     * @param   array<string, mixed>   $attributes
     *
     * @return TModel
     */
    public function create(array $attributes): Model;

    /**
     * Update an existing model.
     *
     * @param   TModel                 $model
     * @param   array<string, mixed>   $attributes
     *
     * @return TModel
     */
    public function update(Model $model, array $attributes): Model;

    /**
     * Delete a model.
     *
     * @param   TModel   $model
     *
     * @return bool
     */
    public function delete(Model $model): bool;

    /**
     * Paginate the models.
     *
     * @param   int   $perPage
     *
     * @return LengthAwarePaginator<TModel>
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    /**
     * Find a model by a specific column value.
     *
     * @param   string   $column
     * @param   mixed    $value
     *
     * @return TModel|null
     */
    public function findBy(string $column, mixed $value): ?Model;

    /**
     * Find all models by a specific column value.
     *
     * @param   string   $column
     * @param   mixed    $value
     *
     * @return Collection<int, TModel>
     */
    public function findAllBy(string $column, mixed $value): Collection;
}
