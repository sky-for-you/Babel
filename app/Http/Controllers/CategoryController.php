<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $categories = Category::query()
        ->withCount('books')
        ->when($keyword, function ($query, $keyword) {
            $query->where('category_name', 'like', '%' . $keyword . '%');
        })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('categories.index', compact(
            'categories',
            'keyword'
        ));
    }
    public function create()
    {
        return view('categories.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,category_name',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'category_name.required' => 'Vui lòng nhập tên danh mục.',
            'category_name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'category_name.unique' => 'Tên danh mục này đã tồn tại.',
        ]);
        Category::create($validated);
        return redirect()
            ->route('categories.index')
            ->with('success', 'Thêm danh mục thành công!');
    }
    public function show(Category $category)
    {
        $category->load(['books' => function ($q) {
        $q->with(['author', 'publisher'])->orderBy('book_name');
    }]);
    return view('categories.show', compact('category'));
    }
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_name')
                    ->ignore($category->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'category_name.required' => 'Vui lòng nhập tên danh mục.',
            'category_name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'category_name.unique' => 'Tên danh mục này đã tồn tại.',
        ]);
        $category->update($validated);
        return redirect()
            ->route('categories.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }
    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Không thể xóa danh mục đang có sách sử dụng.');
        }
        $category->delete();
        return redirect()
            ->route('categories.index')
            ->with('success', 'Xóa danh mục thành công!');
    }
}