<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        return view('wallet.index')->with([
            'wallet_balance' => Auth::user()->wallet_balance,
        ]);
    }
}
