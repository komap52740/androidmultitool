<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        return view('dashboard', [
            'orders' => Order::query()
                ->with(['product', 'account'])
                ->where(function ($query) use ($user): void {
                    $query
                        ->where('user_id', $user->id)
                        ->orWhere('customer_email', $user->email);
                })
                ->latest()
                ->get(),
        ]);
    }
}
