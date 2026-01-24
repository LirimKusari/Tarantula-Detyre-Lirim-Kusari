<?php

namespace App\Repositories\MaintenanceRequestRepository;

use App\Models\MaintenanceRequest;
use App\Repositories\BaseRepository\BaseRepository;

/**
 * @extends BaseRepository<MaintenanceRequest>
 */
class MaintenanceRequestRepository extends BaseRepository implements MaintenanceRequestRepositoryInterface{
    /**
     * @param MaintenanceRequest $model
     */
    public function __construct(MaintenanceRequest $model){
        parent::__construct($model);
    }
}
