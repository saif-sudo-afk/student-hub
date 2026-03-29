<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TpTdController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->get('q'));
        $major = trim((string) $request->get('major'));
        $studyYear = trim((string) $request->get('study_year'));
        $type = trim((string) $request->get('type'));

        if ($user->role === 'student') {
            if ($major === '' && $user->major) {
                $major = $user->major;
            }
            if ($studyYear === '' && $user->study_year) {
                $studyYear = $user->study_year;
            }
        }

        $query = Material::query()
            ->whereIn('category', ['tp', 'td'])
            ->with('uploader')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($type !== '' && in_array($type, ['tp', 'td'], true)) {
            $query->where('category', $type);
        }

        if ($major !== '') {
            $query->where(function ($builder) use ($major) {
                $builder->whereNull('major')->orWhere('major', $major);
            });
        }

        if ($studyYear !== '') {
            $query->where(function ($builder) use ($studyYear) {
                $builder->whereNull('study_year')->orWhere('study_year', $studyYear);
            });
        }

        $materials = $query->paginate(8)->withQueryString();

        $majors = Material::query()
            ->whereIn('category', ['tp', 'td'])
            ->select('major')
            ->whereNotNull('major')
            ->distinct()
            ->orderBy('major')
            ->pluck('major');

        $years = Material::query()
            ->whereIn('category', ['tp', 'td'])
            ->select('study_year')
            ->whereNotNull('study_year')
            ->distinct()
            ->orderBy('study_year')
            ->pluck('study_year');

        $editMaterial = null;
        $editId = $request->get('edit');

        if ($editId && in_array($user->role, ['admin', 'professor'], true)) {
            $editMaterial = Material::whereIn('category', ['tp', 'td'])->findOrFail($editId);
            if ($user->role !== 'admin' && $editMaterial->uploaded_by !== $user->id) {
                abort(403);
            }
        }

        return view('features.tp-td', [
            'materials' => $materials,
            'majors' => $majors,
            'years' => $years,
            'filters' => [
                'q' => $search,
                'major' => $major,
                'study_year' => $studyYear,
                'type' => $type,
            ],
            'editMaterial' => $editMaterial,
        ]);
    }
}
