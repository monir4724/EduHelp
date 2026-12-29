<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CurriculumController extends Controller
{
    private const TABLE_MAP = [
        'version' => 'curriculum_versions',
        'subject' => 'subjects',
        'paper' => 'papers',
        'chapter' => 'chapters',
        'concept' => 'concepts',
    ];

    public function index(): JsonResponse
    {
        $versions = DB::table('curriculum_versions')->orderBy('id')->get();
        $subjects = DB::table('subjects')->orderBy('id')->get()->groupBy('version_id');
        $chapters = DB::table('chapters')->orderBy('order_no')->get()->groupBy('subject_id');
        $concepts = DB::table('concepts')->orderBy('id')->get()->groupBy('chapter_id');

        $tree = $versions->map(function ($v) use ($subjects, $chapters, $concepts) {
            $vSubs = ($subjects->get($v->id) ?? collect())->map(function ($s) use ($chapters, $concepts) {
                $sChs = ($chapters->get($s->id) ?? collect())->map(function ($c) use ($concepts) {
                    $c->concepts = ($concepts->get($c->id) ?? collect())->values();
                    return $c;
                });
                $s->chapters = $sChs->values();
                return $s;
            });
            $v->subjects = $vSubs->values();
            return $v;
        });

        return response()->json(['versions' => $tree]);
    }

    public function store(Request $request, string $type): JsonResponse
    {
        if (!isset(self::TABLE_MAP[$type])) {
            return response()->json(['message' => 'অবৈধ ধরন।'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'parent_id' => ['nullable', 'integer'],
            'class_level' => ['nullable', 'integer', 'between:6,12'],
        ]);

        $data = [
            'name' => $validated['name'],
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($type === 'subject') {
            $data['version_id'] = $validated['parent_id'] ?? DB::table('curriculum_versions')->value('id');
            $data['class_level'] = $validated['class_level'] ?? 9;
        } elseif ($type === 'paper') {
            $data['subject_id'] = $validated['parent_id'];
        } elseif ($type === 'chapter') {
            $data['subject_id'] = $validated['parent_id'];
        } elseif ($type === 'concept') {
            $data['chapter_id'] = $validated['parent_id'];
        }

        $id = DB::table(self::TABLE_MAP[$type])->insertGetId($data);
        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, "create_{$type}", $type, $id, ['name' => $validated['name']]);

        return response()->json(['id' => $id], 201);
    }

    public function update(Request $request, string $type, int $id): JsonResponse
    {
        if (!isset(self::TABLE_MAP[$type])) {
            return response()->json(['message' => 'অবৈধ ধরন।'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:180'],
            'is_active' => ['sometimes', 'boolean'],
            'class_level' => ['sometimes', 'integer', 'between:6,12'],
        ]);

        $validated['updated_at'] = now();
        DB::table(self::TABLE_MAP[$type])->where('id', $id)->update($validated);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, "update_{$type}", $type, $id, $validated);

        return response()->json(['message' => 'হালনাগাদ হয়েছে।']);
    }
}
