<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReaderController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $readers = Reader::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('reader_code', 'like', "%{$keyword}%")
                      ->orWhere('reader_name', 'like', "%{$keyword}%")
                      ->orWhere('phone', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('readers.index', compact(
            'readers',
            'keyword'
        ));
    }

    public function create()
    {
        return view('readers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reader_code' => [
                'required',
                'string',
                'max:30',
                'unique:readers,reader_code',
            ],
            'reader_name' => [
                'required',
                'string',
                'max:255',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gender' => [
                'nullable',
                Rule::in(['Nam', 'Nữ', 'Khác']),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'address' => [
                'nullable',
                'string',
                'max:500',
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ], [
            'reader_code.required' => 'Vui lòng nhập mã độc giả.',
            'reader_code.unique' => 'Mã độc giả đã tồn tại.',
            'reader_name.required' => 'Vui lòng nhập tên độc giả.',
            'date_of_birth.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
            'gender.in' => 'Giới tính không hợp lệ.',
            'email.email' => 'Email không đúng định dạng.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);
        Reader::create($validated);
        return redirect()
            ->route('readers.index')
            ->with('success', 'Thêm độc giả thành công!');
    }

    public function show(Reader $reader)
    {
        $reader->load([
            'borrowings' => function ($query) {
                $query->orderByDesc('id');
            }
        ]);
        return view('readers.show', compact('reader'));
    }

    public function edit(Reader $reader)
    {
        return view('readers.edit', compact('reader'));
    }

    public function update(Request $request, Reader $reader)
    {
        $validated = $request->validate([
            'reader_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('readers', 'reader_code')
                    ->ignore($reader->id),
            ],
            'reader_name' => [
                'required',
                'string',
                'max:255',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gender' => [
                'nullable',
                Rule::in(['Nam', 'Nữ', 'Khác']),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'address' => [
                'nullable',
                'string',
                'max:500',
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ], [
            'reader_code.required' => 'Vui lòng nhập mã độc giả.',
            'reader_code.unique' => 'Mã độc giả đã tồn tại.',
            'reader_name.required' => 'Vui lòng nhập tên độc giả.',
            'date_of_birth.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
            'email.email' => 'Email không đúng định dạng.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);
        $reader->update($validated);
        return redirect()
            ->route('readers.index')
            ->with('success', 'Cập nhật độc giả thành công!');
    }

    public function destroy(Reader $reader)
    {
        if ($reader->borrowings()->exists()) {
            return redirect()
                ->route('readers.index')
                ->with(
                    'error',
                    'Không thể xóa độc giả đã có lịch sử mượn sách. Bạn có thể chuyển trạng thái sang Ngừng hoạt động.'
                );
        }
        $reader->delete();
        return redirect()
            ->route('readers.index')
            ->with('success', 'Xóa độc giả thành công!');
    }
}
