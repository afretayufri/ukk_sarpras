<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Constants\ResponseConst;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $keywords = $request->keywords;

        $data = Category::when($keywords, function ($query) use ($keywords) {
            $query->where('name', 'like', "%{$keywords}%");
        })
        ->paginate(20)
        ->withQueryString();

        return view('admin.categories.index', compact('data', 'keywords'));
    }

    public function create()
    {
        return view('admin.categories.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', ResponseConst::SUCCESS_MESSAGE_CREATED);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.update', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', ResponseConst::SUCCESS_MESSAGE_UPDATED);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', ResponseConst::SUCCESS_MESSAGE_DELETED);
    }
}
