<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $books = Book::with(['category', 'author', 'publisher'])
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('book_name', 'like', '%' . $keyword . '%')
                        ->orWhere('isbn', 'like', '%' . $keyword . '%');
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('books.index', compact('books', 'keyword'));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name')->get();
        $authors = Author::orderBy('author_name')->get();
        $publishers = Publisher::orderBy('publisher_name')->get();
        return view('books.create', compact(
            'categories',
            'authors',
            'publishers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'nullable|required_unless:is_self_published,1|exists:publishers,id',
            'is_self_published' => 'nullable|boolean',
            'isbn' => 'nullable|string|max:30|unique:books,isbn',
            'book_name' => 'required|string|max:255',
            'published_date' => 'nullable|date|before_or_equal:today',
            'total_quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0|lte:total_quantity',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'publisher_id.required_unless' => 'Vui lòng chọn nhà xuất bản hoặc đánh dấu "Tác giả tự xuất bản".',
            'cover_image.image' => 'Ảnh bìa phải là file hình ảnh.',
            'cover_image.mimes' => 'Ảnh bìa chỉ chấp nhận JPG, PNG, WEBP.',
            'cover_image.max' => 'Ảnh bìa không được vượt quá 5MB.',
        ]);
        if ($request->boolean('is_self_published')) {
            $validated['publisher_id'] = null;
            $validated['is_self_published'] = true;
        } else {
            $validated['is_self_published'] = false;
        }
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }
        Book::create($validated);
        return redirect()
            ->route('books.index')
            ->with('success', 'Thêm sách thành công!');
    }

    public function show(string $id)
    {
        $book = Book::with([
            'category',
            'author',
            'publisher'
        ])->findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::orderBy('category_name')->get();
        $authors = Author::orderBy('author_name')->get();
        $publishers = Publisher::orderBy('publisher_name')->get();
        return view('books.edit', compact(
            'book',
            'categories',
            'authors',
            'publishers'
        ));
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'nullable|required_unless:is_self_published,1|exists:publishers,id',
            'is_self_published' => 'nullable|boolean',
            'isbn' => [
                'nullable', 'string', 'max:30',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'book_name' => 'required|string|max:255',
            'published_date' => 'nullable|date|before_or_equal:today',
            'total_quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0|lte:total_quantity',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'publisher_id.required_unless' => 'Vui lòng chọn nhà xuất bản hoặc đánh dấu "Tác giả tự xuất bản".',
            'cover_image.image' => 'Ảnh bìa phải là file hình ảnh.',
            'cover_image.mimes' => 'Ảnh bìa chỉ chấp nhận JPG, PNG, WEBP.',
            'cover_image.max' => 'Ảnh bìa không được vượt quá 5MB.',
        ]);
        if ($request->boolean('is_self_published')) {
            $validated['publisher_id'] = null;
            $validated['is_self_published'] = true;
        } else {
            $validated['is_self_published'] = false;
        }
        $oldCover = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }
        $book->update($validated);
        if ($request->hasFile('cover_image') && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }
        return redirect()
            ->route('books.index')
            ->with('success', 'Cập nhật sách thành công!');
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        if ($book->borrowingDetails()->exists()) {
            return redirect()
                ->route('books.index')
                ->with('error', 'Không thể xóa sách đã có trong phiếu mượn!');
        }
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return redirect()
            ->route('books.index')
            ->with('success', 'Xóa sách thành công!');
    }
}