<?php

namespace App\Services\GradebookService;

use App\Data\Gradebook\ExportGradebookData;
use App\Data\Gradebook\GradebookData;

interface GradebookServiceInterface{
    public function getGradebook(GradebookData $data): array;

    public function exportGradebook(ExportGradebookData $data): array;
}
