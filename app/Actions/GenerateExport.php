<?php

namespace App\Actions;

use App\Enums\ExportStatus;
use App\Jobs\Export;
use App\Models\Export as ExportModel;
use App\Models\User;

class GenerateExport
{
    public function execute(User $user, string $type, array $filters = []): ExportModel
    {
        $export = ExportModel::create([
            'status' => ExportStatus::PENDING,
        ]);

        Export::dispatch($user, $type, $export, $filters);

        return $export;
    }
}
