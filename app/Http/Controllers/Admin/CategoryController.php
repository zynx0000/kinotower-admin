<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::with('parent')->withCount('films')->orderBy('name')->paginate(12)]);
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category, 'parents' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'parent_id' => ['nullable', 'exists:categories,id']]);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => Category::whereKeyNot($category->id)->orderBy('name')->get()]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'parent_id' => ['nullable', 'exists:categories,id']]);
        if (($data['parent_id'] ?? null) == $category->id) {
            return back()->withErrors(['parent_id' => 'Жанр не может быть родителем самого себя.'])->withInput();
        } $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр обновлён.');
    }

    public function destroy(Category $category)
    {
        $category->films()->detach();
        $category->delete();

        return back()->with('success', 'Жанр удалён.');
    }
}
