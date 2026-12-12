<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reader;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $borrowings = Borrowing::with(['reader', 'user'])
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('borrowing_code', 'like', "%{$keyword}%")
                      ->orWhereHas('reader', function ($readerQuery) use ($keyword) {
                          $readerQuery->where('reader_name', 'like', "%{$keyword}%")
                              ->orWhere('reader_code', 'like', "%{$keyword}%");
                      });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('borrowings.index', compact(
            'borrowings',
            'keyword'
        ));
    }
    public function create()
    {
        $readers = Reader::where('status', 'Active')
            ->orderBy('reader_name')
            ->get();
        $books = Book::where('available_quantity', '>', 0)
            ->orderBy('book_name')
            ->get();
        return view('borrowings.create', compact(
            'readers',
            'books'
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reader_id' => [
                'required',
                'exists:readers,id',
            ],
            'borrow_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'due_date' => [
                'required',
                'date',
                'after_or_equal:borrow_date',
            ],
            'note' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.book_id' => [
                'required',
                'distinct',
                'exists:books,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'reader_id.required' => 'Vui lòng chọn độc giả.',
            'reader_id.exists' => 'Độc giả không tồn tại.',
            'borrow_date.required' => 'Vui lòng chọn ngày mượn.',
            'borrow_date.before_or_equal' => 'Ngày mượn không được lớn hơn ngày hiện tại.',
            'due_date.required' => 'Vui lòng chọn hạn trả.',
            'due_date.after_or_equal' => 'Hạn trả phải bằng hoặc sau ngày mượn.',
            'items.required' => 'Vui lòng chọn ít nhất một cuốn sách.',
            'items.min' => 'Phiếu mượn phải có ít nhất một cuốn sách.',
            'items.*.book_id.required' => 'Vui lòng chọn sách.',
            'items.*.book_id.distinct' => 'Không được chọn trùng sách trong cùng phiếu mượn.',
            'items.*.book_id.exists' => 'Sách được chọn không tồn tại.',
            'items.*.quantity.required' => 'Vui lòng nhập số lượng.',
            'items.*.quantity.integer' => 'Số lượng phải là số nguyên.',
            'items.*.quantity.min' => 'Số lượng phải lớn hơn 0.',
        ]);
        $borrowing = DB::transaction(function () use ($validated) {
            $reader = Reader::whereKey($validated['reader_id'])
                ->lockForUpdate()
                ->firstOrFail();
            if ($reader->status !== 'Active') {
                throw ValidationException::withMessages([
                    'reader_id' => 'Độc giả đang ngừng hoạt động, không thể mượn sách.',
                ]);
            }
            $items = collect($validated['items'])
                ->sortBy('book_id')
                ->values();
            $lockedBooks = [];
            foreach ($items as $item) {
                $book = Book::whereKey($item['book_id'])
                    ->lockForUpdate()
                    ->firstOrFail();
                if ($book->available_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Sách '{$book->book_name}' chỉ còn {$book->available_quantity} cuốn.",
                    ]);
                }
                $lockedBooks[$book->id] = $book;
            }
            do {
                $code = 'PM' . now()->format('Ymd')
                    . strtoupper(Str::random(6));
            } while (Borrowing::where('borrowing_code', $code)->exists());
            $borrowing = Borrowing::create([
                'borrowing_code' => $code,
                'reader_id' => $reader->id,
                'user_id' => auth()->id(),
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'Borrowing',
                'note' => $validated['note'] ?? null,
            ]);
            foreach ($items as $item) {
                $book = $lockedBooks[$item['book_id']];
                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                ]);
                $book->decrement(
                    'available_quantity',
                    $item['quantity']
                );
            }
            return $borrowing;
        });
        return redirect()
            ->route('borrowings.show', $borrowing->id)
            ->with('success', 'Tạo phiếu mượn thành công!');
    }
    public function show(Borrowing $borrowing)
    {
        $borrowing->load([
            'reader',
            'user',
            'details.book',
            'returnReceipts',
        ]);
        return view('borrowings.show', compact('borrowing'));
    }
       public function edit(Borrowing $borrowing)
    {
        return redirect()
            ->route('borrowings.show', $borrowing->id)
            ->with('error', 'Không thể chỉnh sửa phiếu mượn đã lập.');
    }
    public function update(Request $request, Borrowing $borrowing)
    {
        return redirect()
            ->route('borrowings.show', $borrowing->id)
            ->with('error', 'Không thể chỉnh sửa phiếu mượn đã lập. Vui lòng hủy phiếu và tạo phiếu mới nếu cần.');
    }
    public function destroy(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();
            if ($borrowing->status === 'Cancelled') {
                throw ValidationException::withMessages([
                    'borrowing' => 'Phiếu mượn này đã được hủy.',
                ]);
            }
            if ($borrowing->returnReceipts()->exists()) {
                throw ValidationException::withMessages([
                    'borrowing' => 'Không thể hủy phiếu đã phát sinh phiếu trả sách.',
                ]);
            }
            $details = $borrowing->details()
                ->orderBy('book_id')
                ->get();
            foreach ($details as $detail) {
                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                if (
                    $book->available_quantity + $detail->quantity
                    > $book->total_quantity
                ) {
                    throw ValidationException::withMessages([
                        'borrowing' => 'Không thể hoàn kho vì số lượng sách không hợp lệ.',
                    ]);
                }
                $book->increment(
                    'available_quantity',
                    $detail->quantity
                );
            }
            $borrowing->update([
                'status' => 'Cancelled',
            ]);
        });
        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Đã hủy phiếu mượn và hoàn lại số lượng sách.');
    }
}
