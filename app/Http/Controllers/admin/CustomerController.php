<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function highValueCustomers() {
        $customers = Customer::with('orders.items')
            ->get()
            ->map(function ($customer) {
                $totalSpent = $customer->orders->sum('total_amount');
                $totalQuantity = $customer->orders->flatMap->items->sum('quantity');
                $totalOrders = $customer->orders->count();

                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'total_orders' => $totalOrders,
                    'total_spent' => $totalSpent,
                    'total_quantity' => $totalQuantity,
                ];
            })
            ->filter(fn($c) => $c['total_spent'] > 500)
            ->values();

        return view('admin.pages.customers.index', compact('customers'));
    }
}
