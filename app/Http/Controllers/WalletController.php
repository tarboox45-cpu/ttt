<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        return view('wallet.index')->with([
            'user' => Auth::user(),
        ]);
    }
}
