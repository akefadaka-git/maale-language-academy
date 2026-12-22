<?php
namespace Modules\Curriculum\Http\Controllers;
use Illuminate\Http\JsonResponse; use Illuminate\Support\Facades\DB;
final class CurriculumManifestController { public function __invoke(): JsonResponse { $items=DB::table('curriculum_packages')->where('status','published')->whereNotNull('published_at')->orderBy('package_key')->get(['package_key','version','content_sha256','published_at']); return response()->json(['manifestVersion'=>1,'curriculumVersion'=>(string)($items->first()->version ?? 'none'),'publishedAt'=>$items->first()?->published_at,'packages'=>$items->map(fn($p)=>['packageId'=>$p->package_key,'version'=>$p->version,'uri'=>url('/api/v1/curriculum/packages/'.$p->package_key.'/'.$p->version),'sha256'=>$p->content_sha256])->values()]); } }
