<?php

namespace Modules\Authorization\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

final class CurriculumPublicationQueueController
{
    public function __invoke(): JsonResponse
    {
        $packages = DB::table('curriculum_packages')
            ->where('status', 'approved')
            ->orderBy('package_key')
            ->get(['package_key', 'version', 'status', 'approved_at']);

        return response()->json(['packages' => $packages]);
    }
}
