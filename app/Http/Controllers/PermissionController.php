<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'name'); // default sort by name
        $direction = $request->input('direction', 'asc'); // asc/desc

        $permissions = Permission::query()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString(); // preserves search & sort in pagination links

        return Inertia::render('permissions/Index', [
            'permissions' => $permissions,
            'filters' => [
                'search' => $search,
                'sort' => $sort,
                'direction' => $direction,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name'
        ]);

        Permission::create([
            'name' => $request->name
        ]);

        return back();
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => "required|unique:permissions,name,{$permission->id}"
        ]);

        $permission->update([
            'name' => $request->name
        ]);

        return back();
    }
}
