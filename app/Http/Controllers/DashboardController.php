<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reader;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalQuantity = Book::sum('total_quantity');
        $totalReaders = Reader::count();
        $totalBorrowings = Borrowing::count();
        $borrowedBooks = DB::table('borrowing_details as bd')
            ->join('borrowings as b', 'b.id', '=', 'bd.borrowing_id')
            ->leftJoinSub(
                DB::table('return_details')
                    ->select(
                        'borrowing_detail_id',
                        DB::raw('SUM(quantity_returned) as returned_quantity')
                    )
                    ->groupBy('borrowing_detail_id'),
                'rd',
                'rd.borrowing_detail_id',
                '=',
                'bd.id'
            )
            ->whereIn('b.status', ['Borrowing', 'PartiallyReturned'])
            ->selectRaw(
                'COALESCE(SUM(bd.quantity - COALESCE(rd.returned_quantity, 0)), 0) as total'
            )
            ->value('total');
        $overdueCount = Borrowing::whereIn(
            'status',
            ['Borrowing', 'PartiallyReturned']
        )
            ->whereDate('due_date', '<', today())
            ->count();
        $overdueBorrowings = Borrowing::with('reader')
            ->whereIn('status', ['Borrowing', 'PartiallyReturned'])
            ->whereDate('due_date', '<', today())
            ->orderBy('due_date')
            ->take(10)
            ->get();
        $chartLabels = [];
        $chartData = [];
        $startMonth = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);
        for ($i = 0; $i < 6; $i++) {
            $start = $startMonth->copy()->addMonths($i);
            $end = $start->copy()->endOfMonth();
            $chartLabels[] = $start->format('m/Y');
            $chartData[] = Borrowing::whereBetween(
                'borrow_date',
                [$start->toDateString(), $end->toDateString()]
            )->count();
        }
        $topBooks = DB::table('borrowing_details as bd')
            ->join('books as b', 'b.id', '=', 'bd.book_id')
            ->select(
                'b.id',
                'b.book_name',
                DB::raw('SUM(bd.quantity) as total_borrowed')
            )
            ->groupBy('b.id', 'b.book_name')
            ->orderByDesc('total_borrowed')
            ->take(5)
            ->get();
        return view('dashboard', compact(
            'totalBooks',
            'totalQuantity',
            'totalReaders',
            'totalBorrowings',
            'borrowedBooks',
            'overdueCount',
            'overdueBorrowings',
            'chartLabels',
            'chartData',
            'topBooks'
        ));
    }
}