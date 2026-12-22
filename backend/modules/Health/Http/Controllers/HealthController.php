<?php
namespace Modules\Health\Http\Controllers;
use Illuminate\Http\JsonResponse;
final class HealthController { public function __invoke(): JsonResponse { return response()->json(['status'=>'ok','apiVersion'=>'v1']); } }
