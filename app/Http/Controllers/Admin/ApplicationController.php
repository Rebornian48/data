<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::query();

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($term = $request->input('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('developer', 'like', "%{$term}%"));
        }

        $rows = $query->orderBy('type')
            ->orderBy('category')
            ->orderBy('position')
            ->orderBy('name')
            ->paginate(100)
            ->withQueryString();

        return view('admin.applications.index', [
            'rows' => $rows,
            'types' => Application::TYPES,
            'categories' => Application::CATEGORIES,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.applications.create', [
            'row' => new Application(['type' => 'fans', 'status' => 'active', 'position' => 0]),
            'types' => Application::TYPES,
            'categories' => Application::CATEGORIES,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        Application::create($this->validate_($request));

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(Application $application)
    {
        return view('admin.applications.edit', [
            'row' => $application,
            'types' => Application::TYPES,
            'categories' => Application::CATEGORIES,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function update(Request $request, Application $application)
    {
        $application->update($this->validate_($request));

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil diupdate.');
    }

    public function destroy(Application $application)
    {
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil dihapus.');
    }

    private function validate_(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(Application::TYPES))],
            'category' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'developer' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:500'],
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
            'last_updated' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
