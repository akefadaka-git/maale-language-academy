<?php

namespace Modules\Authorization\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

final class CurriculumReviewQueueController
{
    public function __invoke(): JsonResponse
    {
        $packages = DB::table('curriculum_packages')
            ->whereIn('status', ['draft', 'in_review'])
            ->orderBy('package_key')
            ->get(['package_key', 'version', 'status', 'created_at']);

        return response()->json(['packages' => $packages]);
    }
}
