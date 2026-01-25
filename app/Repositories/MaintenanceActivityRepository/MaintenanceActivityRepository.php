<?php

namespace App\Repositories\MaintenanceActivityRepository;

use App\Models\MaintenanceActivity;
use App\Repositories\BaseRepository\BaseRepository;

/**
 * @extends BaseRepository<MaintenanceActivity>
 */
class MaintenanceActivityRepository extends BaseRepository implements MaintenanceActivityRepositoryInterface{
    /**
     * @param   MaintenanceActivity   $model
     */
    public function __construct(MaintenanceActivity $model){
        parent::__construct($model);
    }
}
