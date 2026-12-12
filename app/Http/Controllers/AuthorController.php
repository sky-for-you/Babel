<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $authors = Author::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where(
                    'author_name',
                    'like',
                    '%' . $keyword . '%'
                );
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('authors.index', compact(
            'authors',
            'keyword'
        ));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'author_name.required' =>
                'Vui lòng nhập tên tác giả.',
            'author_name.max' =>
                'Tên tác giả không được vượt quá 255 ký tự.',
        ]);
        Author::create($validated);
        return redirect()
            ->route('authors.index')
            ->with('success', 'Thêm tác giả thành công!');
    }

    public function show(Author $author)
    {  
        $author->load(['books.category', 'books.publisher']);
        return view('authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'author_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'author_name.required' =>
                'Vui lòng nhập tên tác giả.',
            'author_name.max' =>
                'Tên tác giả không được vượt quá 255 ký tự.',
        ]);
        $author->update($validated);
        return redirect()
            ->route('authors.index')
            ->with('success', 'Cập nhật tác giả thành công!');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return redirect()
                ->route('authors.index')
                ->with(
                    'error',
                    'Không thể xóa tác giả đang có sách sử dụng.'
                );
        }
        $author->delete();
        return redirect()
            ->route('authors.index')
            ->with('success', 'Xóa tác giả thành công!');
    }
}
