<?php

namespace App\Services\DashboardService;

use App\Data\Dashboard\ProfessorDashboardData;
use App\Data\Dashboard\StudentDashboardData;

interface DashboardServiceInterface{
    public function studentDashboard(StudentDashboardData $data): array;

    public function professorDashboard(ProfessorDashboardData $data): array;
}
