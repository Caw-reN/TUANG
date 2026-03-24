<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();
        
        $transactions = Transaction::with(['wallet', 'category'])
                        ->where('user_id', $user_id)
                        ->orderBy('date', 'desc')
                        ->orderBy('id', 'desc')
                        ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $user_id = Auth::id();
        $wallets = Wallet::where('user_id', $user_id)->get();
        $categories = Category::where('user_id', $user_id)->get();

        return view('transactions.create', compact('wallets', 'categories'));
    }

    public function store(Request $request)
    {
        $user_id = Auth::id();

        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'required|exists:categories,id',
            'note' => 'nullable|string|max:255',
            'date' => 'required|date'
        ]);

        Transaction::create([
            'user_id' => $user_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'wallet_id' => $request->wallet_id,
            'category_id' => $request->category_id,
            'note' => $request->note,
            'date' => $request->date
        ]);

        $wallet = Wallet::findOrFail($request->wallet_id);

        if($request->type == 'expense') {
            $wallet->balance -= $request->amount;
        } else {
            $wallet->balance += $request->amount;
        }

        $wallet->save();

        return redirect('/transactions')->with('success', 'Berhasil mencatat transaksi');
    }

   public function destroy($id)
   {

        DB::transaction( function () use ($id) {

            $transaction = Transaction::findOrFail($id);

            if($transaction->type == 'transfer') {
                $source_wallet = Wallet::findOrFail($transaction->wallet_id);
                $source_wallet->balance += $transaction->amount;
                $source_wallet->save();

                $target_wallet = Wallet::findOrFail($transaction->to_wallet_id);
                $target_wallet->balance -= $transaction->amount;
                $target_wallet->save();
            } else {
                $wallet = Wallet::findOrFail($transaction->wallet_id);

                if($transaction->type == 'income') {
                        $wallet->balance -= $transaction->amount;
                } else {
                        $wallet->balance += $transaction->amount;
                }
                $wallet->save();
            }

            $transaction->delete();
        });  

        return redirect()->back()->with('success', 'Berhasil menghapus transaksi dan saldo telah dikembalikan');
    }

    public function edit($id)
    {
        $user_id = Auth::id();

        $transaction = Transaction::findOrFail($id);

        $wallets = Wallet::where('user_id', $user_id)->get();
        $categories = Category::where('user_id', $user_id)->get();

        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $updated_data = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'required|exists:categories,id',
            'note' => 'nullable|string|max:255',
            'date' => 'required|date'
        ]);

        DB::transaction(function () use ($id, $updated_data){

            $transaction = Transaction::findOrFail($id); 
            $old_wallet = Wallet::findOrFail($transaction->wallet_id);

            if($transaction->type == 'income') {
                $old_wallet->balance -= $transaction->amount;
            } else {
                $old_wallet->balance += $transaction->amount;
            }

            $old_wallet->save();

            $transaction->update($updated_data);

            $new_wallet = Wallet::findOrFail($updated_data['wallet_id']);

            if($updated_data['type'] == 'income') {
                $new_wallet->balance += $updated_data['amount']; 
            } else {            
                $new_wallet->balance -= $updated_data['amount']; 
            }

            $new_wallet->save();
        });

        return redirect('/transactions')->with('success', 'Berhasil update data transaksi');
    }

    
}
