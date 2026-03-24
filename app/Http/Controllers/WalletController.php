<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();

        $wallets = Wallet::where('user_id', $user_id)->get();

        return view('wallets.index', compact('wallets'));
    }

    public function store(Request $request)
    {
        $user_id = Auth::id();

        Wallet::create([
            'user_id' => $user_id,
            'name' => $request->name,
            'balance' => $request->balance,
            'icon' => $request->icon
        ]);

        return redirect('/wallets')->with('success', 'Hore, Berhasil Menambahkan Dompet');
        }
        
    public function destroy($id)
    {
        Wallet::findOrFail($id)->delete();            
            
        return redirect('/wallets')->with('success', 'Dompet berhasil di hapus');
    }

    public function edit($id)
    {
        $wallet = Wallet::findOrFail($id);

        return view('wallets.edit', compact('wallet'));
    }

    public function update(Request $request, $id)
    {
        $wallet =  Wallet::findOrFail($id);

        $wallet->update([
            'name' => $request->name,
            'balance' => $request->balance,
            'icon' => $request->icon
        ]);

        return redirect('/wallets')->with('success', 'Dompet berhasil di perbarui');
    }

    public function processTransfer(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id', 
            'to_wallet_id' => 'required|exists:wallets,id|different:wallet_id', 
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:255',
            'date' => 'required|date'
        ],[
            'to_wallet_id.different' => '> sys.error: Tujuan tidak boleh sama dengan sumber.'
        ]);

        DB::transaction(function () use ($request){

            $source_wallet = Wallet::findOrFail($request->wallet_id);
            $source_wallet->balance -= $request->amount;
            $source_wallet->save();

            $target_wallet = Wallet::findOrFail($request->to_wallet_id);
            $target_wallet->balance += $request->amount;
            $target_wallet->save();

            $user_id = Auth::id();
            Transaction::create([
                'user_id' => $user_id,
                'type' => 'transfer',
                'wallet_id' => $request->wallet_id,
                'to_wallet_id' => $request->to_wallet_id,
                'amount' => $request->amount,
                'date' => $request->date,
                'note' => $request->note ?? 'Transfer saldo'
            ]);
        });

        return redirect('/wallets')->with('success', 'Berhasil transfer saldo');

    }

    
}
