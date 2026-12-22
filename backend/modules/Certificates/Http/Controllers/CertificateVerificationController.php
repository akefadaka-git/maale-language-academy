<?php
namespace Modules\Certificates\Http\Controllers;
use Illuminate\Http\JsonResponse; use Illuminate\Support\Facades\DB;
final class CertificateVerificationController { public function __invoke(string $verificationId): JsonResponse { $c=DB::table('certificates')->where('verification_id',$verificationId)->first(); if(!$c)return response()->json(['message'=>'Certificate not found.'],404);$revoked=$c->revoked_at!==null;return response()->json(['authentic'=>!$revoked&&$c->achievement_status==='achieved','achievementStatus'=>$revoked?'revoked':$c->achievement_status,'certificateType'=>$c->certificate_type,'level'=>$c->level_number,'displayName'=>$c->display_name,'issuedOn'=>$c->issued_on,'curriculumVersion'=>$c->curriculum_version,'assessmentVersion'=>$c->assessment_version]); } }
