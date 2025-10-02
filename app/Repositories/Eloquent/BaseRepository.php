<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(array $columns = ['*'])
    {
        return $this->model->all($columns);
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $record = $this->find($id);
        $record->update($data);
        return $record;
    }

    public function delete(int $id)
    {
        $record = $this->find($id);
        return $record->delete();
    }

    /**
     * Upload file image chung
     *
     * @param UploadedFile $file
     * @param string $folder // vd: 'products', 'categories'
     * @param string|null $prefix // prefix tên file
     * @return string filename lưu trong DB
     */
    public function uploadImage(UploadedFile $file, string $folder, ?string $prefix = null): string
    {
        $prefix = $prefix ?? 'file';
        $filename = time() . '_' . Str::slug($prefix) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/' . $folder, $filename);
        return $filename;
    }
}
