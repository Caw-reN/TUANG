<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id();
        
        $month = $request->query('month', date('n'));
        $year = $request->query('year', date('Y'));

        $total_balance = Wallet::where('user_id', $user_id)->sum('balance');

        $total_income = Transaction::where('user_id', $user_id)->where('type', 'income')->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $total_expense = Transaction::where('user_id', $user_id)->where('type', 'expense')->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');

        $recent_transactions = Transaction::where('user_id', $user_id)->whereMonth('date', $month)->whereYear('date', $year)->orderBy('date', 'desc')->orderBy('id', 'desc')->limit(5)->get();
    
        $expense_by_category = Transaction::with('category')
                                ->where('user_id', $user_id)
                                ->where('type', 'expense')
                                ->whereMonth('date', $month)
                                ->whereYear('date', $year)
                                ->selectRaw('category_id, sum(amount) as total' )
                                ->groupBy('category_id')
                                ->get();

        $pie_labels = $expense_by_category->pluck('category.name');
        $pie_data = $expense_by_category->pluck('total');


        $line_labels = [];
        $income_data = [];
        $expense_data = [];

        $start_date = Carbon::now()->subDays(6)->format('Y-m-d');
        $end_date = Carbon::now()->format('Y-m-d');

        $transactions_7_days = Transaction::where('user_id', $user_id)
                                ->whereBetween('date', [$start_date, $end_date])
                                ->get();

        for($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $date_string = $date->format('Y-m-d');

            $line_labels[] = $date->format('d M');

            $income_data[] = $transactions_7_days->where('date', $date_string)
                                                ->where('type', 'income')
                                                ->sum('amount');

            $expense_data[] = $transactions_7_days->where('date', $date_string)
                                                    ->where('type', 'expense')
                                                    ->sum('amount');
        }

        return view(
            'dashboard.index', 
            compact(
                'total_balance', 
                'total_income', 
                'total_expense', 
                'pie_labels',
                'pie_data',
                'line_labels',
                'income_data',
                'expense_data',
                'recent_transactions', 
                'month', 
                'year'
            )
        );
    }
}
