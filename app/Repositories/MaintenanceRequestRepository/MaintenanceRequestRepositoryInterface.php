<?php

namespace App\Repositories\MaintenanceRequestRepository;

use App\Models\MaintenanceRequest;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Http\UploadedFile;

/**
 * @extends BaseRepositoryInterface<MaintenanceRequest>
 */
interface MaintenanceRequestRepositoryInterface extends BaseRepositoryInterface{
    /**
     * Get maintenance request with user, technician, and activities relations.
     *
     * @param   int   $id
     *
     * @return MaintenanceRequest
     */
    public function findWithRelations(int $id): MaintenanceRequest;

    /**
     * Store an uploaded image file.
     *
     * @param   UploadedFile   $file
     * @param   string         $directory
     * @param   string         $disk
     *
     * @return string The stored file path
     */
    public function storeImage(UploadedFile $file, string $directory = 'maintenance-requests', string $disk = 'public'
    ): string;
}
