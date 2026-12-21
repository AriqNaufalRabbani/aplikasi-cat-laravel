<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Kategori::query()
            ->withCount('modules')
            ->orderBy('id')
            ->get();

        $colors = ['blue', 'brown', 'cyan', 'purple', 'green', 'red', 'amber'];

        return view('admin.categories.index', compact('categories', 'colors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:kategori,name'],
            'color' => ['required', 'string', 'max:50'],
            'aktif' => ['required', 'in:Y,N'],
        ]);

        Kategori::create([
            'name' => strtoupper(trim($data['name'])),
            'color' => $data['color'],
            'aktif' => $data['aktif'],
            'crtby' => $request->user()->username,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:kategori,name,' . $category->id],
            'color' => ['required', 'string', 'max:50'],
            'aktif' => ['required', 'in:Y,N'],
        ]);

        $oldName = $category->name;
        $newName = strtoupper(trim($data['name']));

        $category->update([
            'name' => $newName,
            'color' => $data['color'],
            'aktif' => $data['aktif'],
            'updby' => $request->user()->username,
        ]);

        if ($oldName !== $newName) {
            \App\Models\Module::where('kategori', $oldName)->update(['kategori' => $newName]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $category): RedirectResponse
    {
        if ($category->modules()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh modul.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
