<?php

namespace App\Services\AdminService;

use App\Data\Admin\BulkDropData;
use App\Data\Admin\BulkEnrollData;
use App\Data\Admin\ChangeRoleData;
use App\Data\Admin\CourseAnalyticsData;
use App\Data\Admin\ListUsersData;
use App\Data\Admin\UpdateUserData;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminServiceInterface{
    public function listUsers(ListUsersData $data): LengthAwarePaginator;

    public function updateUser(UpdateUserData $data): User;

    public function changeRole(ChangeRoleData $data): User;

    public function bulkEnroll(BulkEnrollData $data): int;

    public function bulkDrop(BulkDropData $data): int;

    public function courseAnalytics(CourseAnalyticsData $data): array;

    public function systemAnalytics(): array;
}
