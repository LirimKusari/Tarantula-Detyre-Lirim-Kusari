<?php

namespace App\Services\MaintenanceRequestService;

use App\Data\MaintenanceRequest\AssignMaintenanceRequestData;
use App\Data\MaintenanceRequest\CreateMaintenanceRequestData;
use App\Data\MaintenanceRequest\UpdateStatusData;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MaintenanceRequestServiceInterface{
    /**
     * Get paginated maintenance requests.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function list(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get a maintenance request by ID with relations.
     *
     * @param int $id
     * @return MaintenanceRequest
     */
    public function show(int $id): MaintenanceRequest;

    /**
     * Create a new maintenance request.
     *
     * @param CreateMaintenanceRequestData $data
     * @param User $user
     * @return MaintenanceRequest
     */
    public function create(CreateMaintenanceRequestData $data, User $user): MaintenanceRequest;

    /**
     * Assign a technician to a maintenance request.
     *
     * @param MaintenanceRequest $maintenanceRequest
     * @param AssignMaintenanceRequestData $data
     * @param User $assignedBy
     * @return MaintenanceRequest
     */
    public function assign(MaintenanceRequest $maintenanceRequest, AssignMaintenanceRequestData $data, User $assignedBy): MaintenanceRequest;

    /**
     * Update the status of a maintenance request.
     *
     * @param MaintenanceRequest $maintenanceRequest
     * @param UpdateStatusData $data
     * @param User $changedBy
     * @return MaintenanceRequest
     */
    public function updateStatus(MaintenanceRequest $maintenanceRequest, UpdateStatusData $data, User $changedBy): MaintenanceRequest;
}
