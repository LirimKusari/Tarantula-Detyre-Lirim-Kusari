<?php

namespace App\Repositories\MaintenanceRequestRepository;

use App\Models\MaintenanceRequest;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Http\UploadedFile;

/**
 * @extends BaseRepository<MaintenanceRequest>
 */
class MaintenanceRequestRepository extends BaseRepository implements MaintenanceRequestRepositoryInterface{
    /**
     * @param   MaintenanceRequest   $model
     */
    public function __construct(MaintenanceRequest $model){
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function findWithRelations(int $id): MaintenanceRequest{
        return $this->model->with(['user', 'technician', 'activities'])->findOrFail($id);
    }

    /**
     * @inheritDoc
     */
    public function storeImage(UploadedFile $file, string $directory = 'maintenance-requests', string $disk = 'public'
    ): string{
        return $file->store($directory, $disk);
    }
}
