<?php

namespace App\Http\Controllers\Course;

use App\Data\Course\AvailableCoursesData;
use App\Data\Course\CourseEnrollmentsData;
use App\Data\Course\CreateCourseData;
use App\Data\Course\DeleteCourseData;
use App\Data\Course\DropCourseData;
use App\Data\Course\EnrollCourseData;
use App\Data\Course\ListCoursesData;
use App\Data\Course\ShowCourseData;
use App\Data\Course\UpdateCourseData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\CourseService\CourseServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class CourseController extends Controller{
    public function __construct(
        private readonly CourseServiceInterface $courseService,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $data = ListCoursesData::fromRequest($request);
            $courses = $this->courseService->list($data);

            return $this->response->status(200, false, 'Courses retrieved')
                ->data($courses)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function store(Request $request): JsonResponse{
        try{
            $data = CreateCourseData::fromRequest($request);
            $course = $this->courseService->create($data);

            return $this->response->status(201, false, 'Course created')
                ->data($course)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function show(int $course, Request $request): JsonResponse{
        try{
            $data = ShowCourseData::fromRequest($request, $course);
            $result = $this->courseService->show($data);

            return $this->response->status(200, false, 'Course retrieved')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function update(int $course, Request $request): JsonResponse{
        try{
            $data = UpdateCourseData::fromRequest($request, $course);
            $result = $this->courseService->update($data);

            return $this->response->status(200, false, 'Course updated')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function destroy(int $course, Request $request): JsonResponse{
        try{
            $data = DeleteCourseData::fromRequest($request, $course);
            $this->courseService->delete($data);

            return $this->response->status(200, false, 'Course deleted')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function available(Request $request): JsonResponse{
        try{
            $data = AvailableCoursesData::fromRequest($request);
            $courses = $this->courseService->available($data);

            return $this->response->status(200, false, 'Available courses')
                ->data($courses)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function enroll(int $course, Request $request): JsonResponse{
        try{
            $data = EnrollCourseData::fromRequest($request, $course);
            $this->courseService->enroll($data);

            return $this->response->status(200, false, 'Enrolled successfully')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function drop(int $course, Request $request): JsonResponse{
        try{
            $data = DropCourseData::fromRequest($request, $course);
            $this->courseService->drop($data);

            return $this->response->status(200, false, 'Dropped successfully')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function enrollments(int $course, Request $request): JsonResponse{
        try{
            $data = CourseEnrollmentsData::fromRequest($request, $course);
            $result = $this->courseService->enrollments($data);

            return $this->response->status(200, false, 'Enrollments retrieved')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
