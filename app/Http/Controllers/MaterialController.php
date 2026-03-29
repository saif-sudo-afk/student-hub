<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string', Rule::in(['course', 'tp', 'td'])],
            'course_id' => ['nullable', 'exists:courses,id'],
            'major' => ['nullable', 'string', 'max:100'],
            'study_year' => ['nullable', 'string', 'max:50'],
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,7z,png,jpg,jpeg'],
        ]);

        if ($data['category'] === 'course' && empty($data['course_id'])) {
            return back()->withErrors(['course_id' => 'Course is required for course materials.'])->withInput();
        }

        $course = null;
        if (! empty($data['course_id'])) {
            $course = Course::find($data['course_id']);
        }

        if ($course && empty($data['major'])) {
            $data['major'] = $course->major;
        }

        if ($course && empty($data['study_year'])) {
            $data['study_year'] = $course->study_year;
        }

        $file = $data['file'];
        $path = $file->store('materials', 'public');

        $material = Material::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'],
            'course_id' => $data['course_id'] ?? null,
            'major' => $data['major'] ?? null,
            'study_year' => $data['study_year'] ?? null,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('status', 'File uploaded: '.$material->title);
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $this->ensureOwnership($material, $request->user()->role, $request->user()->id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'major' => ['nullable', 'string', 'max:100'],
            'study_year' => ['nullable', 'string', 'max:50'],
        ]);

        $material->update($data);

        return back()->with('status', 'Material updated.');
    }

    public function destroy(Request $request, Material $material): RedirectResponse
    {
        $this->ensureOwnership($material, $request->user()->role, $request->user()->id);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return back()->with('status', 'Material deleted.');
    }

    public function download(Request $request, Material $material)
    {
        if (! $this->canAccess($request->user(), $material)) {
            abort(403);
        }

        return Storage::disk('public')->download($material->file_path, $material->original_name);
    }

    private function ensureOwnership(Material $material, string $role, int $userId): void
    {
        if ($role === 'admin') {
            return;
        }

        if ($material->uploaded_by !== $userId) {
            abort(403);
        }
    }

    private function canAccess($user, Material $material): bool
    {
        if (! $user) {
            return false;
        }

        if (in_array($user->role, ['admin', 'professor'], true)) {
            return true;
        }

        if ($material->major && $user->major && $material->major !== $user->major) {
            return false;
        }

        if ($material->study_year && $user->study_year && $material->study_year !== $user->study_year) {
            return false;
        }

        return true;
    }
}
