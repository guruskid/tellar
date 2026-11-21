<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundQueueController extends Controller
{
    public function index()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $transactions = Transaction::whereIn('status', ['failed', 'cancelled', 'canceled', 'failure'])
            ->where('failed_count', 0)
            ->latest()
            ->paginate(30);

        return view('account.admin-refunds', compact('transactions'));
    }
}
