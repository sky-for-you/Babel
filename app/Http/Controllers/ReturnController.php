<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\ReturnReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $returns = ReturnReceipt::with([
            'borrowing.reader',
            'user',
            'details',
        ])
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('return_code', 'like', "%{$keyword}%")
                      ->orWhereHas('borrowing', function ($b) use ($keyword) {
                          $b->where('borrowing_code', 'like', "%{$keyword}%")
                            ->orWhereHas('reader', function ($r) use ($keyword) {
                                $r->where('reader_name', 'like', "%{$keyword}%");
                            });
                      });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('returns.index', compact('returns', 'keyword'));
    }
    public function create()
    {
        $borrowings = Borrowing::with([
            'reader',
            'details.book',
            'details.returnDetails',
        ])
            ->whereIn('status', ['Borrowing', 'PartiallyReturned'])
            ->orderByDesc('id')
            ->get()
            ->filter(function ($borrowing) {
                return $borrowing->details->contains(function ($detail) {
                    $returned = $detail->returnDetails->sum('quantity_returned');
                    return $returned < $detail->quantity;
                });
            })
            ->values();
        return view('returns.create', compact('borrowings'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => [
                'required',
                'exists:borrowings,id',
            ],
            'return_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'note' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:0',
            ],
            'items.*.borrowing_detail_id' => [
                'required',
                'distinct',
                'exists:borrowing_details,id',
            ],
            'items.*.quantity_returned' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.book_condition' => [
                'required',
                'in:Good,Damaged,Lost',
            ],
            'items.*.note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'borrowing_id.required' => 'Vui lòng chọn phiếu mượn.',
            'borrowing_id.exists' => 'Phiếu mượn không tồn tại.',
            'return_date.required' => 'Vui lòng chọn ngày trả.',
            'return_date.before_or_equal' => 'Ngày trả không được lớn hơn ngày hiện tại.',
            'items.required' => 'Vui lòng chọn ít nhất một sách cần trả.',
            'items.min' => 'Vui lòng chọn ít nhất một sách cần trả.',
            'items.*.borrowing_detail_id.required' => 'Không tìm thấy sách cần trả.',
            'items.*.borrowing_detail_id.distinct' => 'Không được chọn trùng sách.',
            'items.*.quantity_returned.required' => 'Vui lòng nhập số lượng trả.',
            'items.*.quantity_returned.integer' => 'Số lượng trả phải là số nguyên.',
            'items.*.quantity_returned.min' => 'Số lượng trả phải lớn hơn 0.',
            'items.*.book_condition.required' => 'Vui lòng chọn tình trạng sách.',
            'items.*.book_condition.in' => 'Tình trạng sách không hợp lệ.',
        ]);
        $receipt = DB::transaction(function () use ($validated) {
            $borrowing = Borrowing::whereKey($validated['borrowing_id'])
                ->lockForUpdate()
                ->firstOrFail();
            if (!in_array($borrowing->status, ['Borrowing', 'PartiallyReturned'])) {
                throw ValidationException::withMessages([
                    'borrowing_id' => 'Phiếu mượn không còn ở trạng thái được phép trả.',
                ]);
            }
            $items = collect($validated['items'])
                ->sortBy('borrowing_detail_id')
                ->values();
            $detailIds = $items->pluck('borrowing_detail_id')->all();
            $borrowingDetails = $borrowing->details()
                ->whereIn('id', $detailIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            if ($borrowingDetails->count() !== count($detailIds)) {
                throw ValidationException::withMessages([
                    'items' => 'Có sách không thuộc phiếu mượn đã chọn.',
                ]);
            }
            if (
                $validated['return_date'] <
                \Carbon\Carbon::parse($borrowing->borrow_date)->format('Y-m-d')
            ) {
                throw ValidationException::withMessages([
                    'return_date' => 'Ngày trả không được trước ngày mượn.',
                ]);
            }
            foreach ($items as $item) {
                $detail = $borrowingDetails[$item['borrowing_detail_id']];
                $alreadyReturned = $detail->returnDetails()
                    ->sum('quantity_returned');
                $remaining = $detail->quantity - $alreadyReturned;
                if ($item['quantity_returned'] > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => "Sách '{$detail->book->book_name}' chỉ còn {$remaining} cuốn chưa trả.",
                    ]);
                }
            }
            do {
                $code = 'PT' . now()->format('Ymd')
                    . strtoupper(Str::random(6));
            } while (ReturnReceipt::where('return_code', $code)->exists());
            $receipt = ReturnReceipt::create([
                'return_code' => $code,
                'borrowing_id' => $borrowing->id,
                'user_id' => auth()->id(),
                'return_date' => $validated['return_date'],
                'note' => $validated['note'] ?? null,
            ]);
            foreach ($items as $item) {
                $detail = $borrowingDetails[$item['borrowing_detail_id']];
                $receipt->details()->create([
                    'borrowing_id' => $borrowing->id,
                    'borrowing_detail_id' => $detail->id,
                    'quantity_returned' => $item['quantity_returned'],
                    'book_condition' => $item['book_condition'],
                    'note' => $item['note'] ?? null,
                ]);
                if ($item['book_condition'] === 'Good') {
                    $book = Book::whereKey($detail->book_id)
                        ->lockForUpdate()
                        ->firstOrFail();
                    $book->increment(
                        'available_quantity',
                        $item['quantity_returned']
                    );
                }
            }
            $allDetails = $borrowing->details()->with('returnDetails')->get();
            $allReturned = true;
            $hasReturned = false;
            foreach ($allDetails as $detail) {
                $returned = $detail->returnDetails->sum('quantity_returned');
                if ($returned > 0) {
                    $hasReturned = true;
                }
                if ($returned < $detail->quantity) {
                    $allReturned = false;
                }
            }
            if ($allReturned) {
                $borrowing->update([
                    'status' => 'Completed',
                ]);
            } elseif ($hasReturned) {
                $borrowing->update([
                    'status' => 'PartiallyReturned',
                ]);
            }
            return $receipt;
        });
        return redirect()
            ->route('returns.show', $receipt->id)
            ->with('success', 'Tạo phiếu trả sách thành công!');
    }
    public function show(ReturnReceipt $return)
    {
        $return->load([
            'borrowing.reader',
            'borrowing.user',
            'user',
            'details.borrowingDetail.book',
        ]);
        return view('returns.show', compact('return'));
    }
    public function edit(ReturnReceipt $return)
    {
        return redirect()
            ->route('returns.show', $return->id)
            ->with('error', 'Không thể chỉnh sửa phiếu trả đã lập.');
    }
    public function update(Request $request, ReturnReceipt $return)
    {
        return redirect()
            ->route('returns.show', $return->id)
            ->with('error', 'Không thể chỉnh sửa phiếu trả đã lập.');
    }
    public function destroy(ReturnReceipt $return)
    {
        return redirect()
            ->route('returns.show', $return->id)
            ->with('error', 'Không thể xóa phiếu trả. Vui lòng bảo toàn lịch sử giao dịch.');
    }
}
