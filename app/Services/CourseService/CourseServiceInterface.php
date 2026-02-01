<?php

namespace App\Services\CourseService;

use App\Data\Course\AvailableCoursesData;
use App\Data\Course\CourseEnrollmentsData;
use App\Data\Course\CreateCourseData;
use App\Data\Course\DeleteCourseData;
use App\Data\Course\DropCourseData;
use App\Data\Course\EnrollCourseData;
use App\Data\Course\ListCoursesData;
use App\Data\Course\ShowCourseData;
use App\Data\Course\UpdateCourseData;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

interface CourseServiceInterface{
    public function list(ListCoursesData $data): Collection;

    public function show(ShowCourseData $data): Course;

    public function create(CreateCourseData $data): Course;

    public function update(UpdateCourseData $data): Course;

    public function delete(DeleteCourseData $data): void;

    public function available(AvailableCoursesData $data): Collection;

    public function enroll(EnrollCourseData $data): void;

    public function drop(DropCourseData $data): void;

    public function enrollments(CourseEnrollmentsData $data): Course;
}
