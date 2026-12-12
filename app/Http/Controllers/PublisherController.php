<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publisher;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::latest()->paginate(10);
        return view('publishers.index', compact('publishers'));
    }

    public function create()
    {
        return view('publishers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'publisher_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255'
        ]);
        Publisher::create($request->only([
            'publisher_name',
            'address',
            'phone',
            'email'
        ]));
        return redirect()->route('publishers.index')
            ->with('success', 'Thêm nhà xuất bản thành công!');
    }

    public function show(string $id)
    {
        $publisher = Publisher::with(['books.author', 'books.category'])
        ->findOrFail($id);
        return view('publishers.show', compact('publisher'));
    }

    public function edit(string $id)
    {
        $publisher = Publisher::findOrFail($id);
        return view('publishers.edit', compact('publisher'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'publisher_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255'
        ]);
        $publisher = Publisher::findOrFail($id);
        $publisher->update($request->only([
            'publisher_name',
            'address',
            'phone',
            'email'
        ]));
        return redirect()->route('publishers.index')
            ->with('success', 'Cập nhật nhà xuất bản thành công!');
    }

    public function destroy(string $id)
    {
        $publisher = Publisher::findOrFail($id);
        if ($publisher->books()->exists()) {
            return redirect()->route('publishers.index')
                ->with('error', 'Không thể xóa nhà xuất bản đang có sách!');
        }
        $publisher->delete();
        return redirect()->route('publishers.index')
            ->with('success', 'Xóa nhà xuất bản thành công!');
    }
}
