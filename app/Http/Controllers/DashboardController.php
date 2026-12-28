<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $overview = [
            ['label' => 'Total Sales', 'value' => '$24,680', 'change' => '+12.5%', 'direction' => 'up', 'icon' => 'sales'],
            ['label' => 'Total Orders', 'value' => '1,248', 'change' => '+8.2%', 'direction' => 'up', 'icon' => 'orders'],
            ['label' => 'Pending Orders', 'value' => '32', 'change' => 'Needs attention', 'direction' => 'neutral', 'icon' => 'pending'],
            ['label' => 'Completed Orders', 'value' => '1,116', 'change' => '+6.4%', 'direction' => 'up', 'icon' => 'completed'],
            ['label' => 'Total Customers', 'value' => '856', 'change' => '+18.1%', 'direction' => 'up', 'icon' => 'customers'],
            ['label' => 'Total Products', 'value' => '48', 'change' => '8 categories', 'direction' => 'neutral', 'icon' => 'products'],
        ];

        $salesSummary = [
            'daily' => ['label' => 'Today', 'value' => '$1,284', 'change' => '+8.4%'],
            'weekly' => ['label' => 'This Week', 'value' => '$7,920', 'change' => '+12.1%'],
            'monthly' => ['label' => 'This Month', 'value' => '$24,680', 'change' => '+16.7%'],
        ];

        $recentOrders = [
            ['id' => '#CC-1048', 'customer' => 'Olivia Martin', 'initials' => 'OM', 'products' => 'Cappuccino, Croissant', 'date' => 'Dec 18, 2026', 'amount' => '$18.50', 'payment' => 'Paid', 'status' => 'Completed'],
            ['id' => '#CC-1047', 'customer' => 'Noah Williams', 'initials' => 'NW', 'products' => 'Caramel Latte', 'date' => 'Dec 18, 2026', 'amount' => '$6.75', 'payment' => 'Paid', 'status' => 'Preparing'],
            ['id' => '#CC-1046', 'customer' => 'Emma Thompson', 'initials' => 'ET', 'products' => 'Americano, Blueberry Muffin', 'date' => 'Dec 18, 2026', 'amount' => '$14.25', 'payment' => 'Pending', 'status' => 'Pending'],
            ['id' => '#CC-1045', 'customer' => 'Liam Anderson', 'initials' => 'LA', 'products' => 'Mocha, Tiramisu', 'date' => 'Dec 17, 2026', 'amount' => '$21.40', 'payment' => 'Paid', 'status' => 'Out for delivery'],
            ['id' => '#CC-1044', 'customer' => 'Sophia Davis', 'initials' => 'SD', 'products' => 'Flat White', 'date' => 'Dec 17, 2026', 'amount' => '$5.90', 'payment' => 'Refunded', 'status' => 'Cancelled'],
        ];

        $popularProducts = [
            ['name' => 'Classic Cappuccino', 'category' => 'Coffee', 'price' => '$5.50', 'orders' => 284, 'tone' => 'cream'],
            ['name' => 'Caramel Latte', 'category' => 'Coffee', 'price' => '$6.75', 'orders' => 231, 'tone' => 'caramel'],
            ['name' => 'Vanilla Cold Brew', 'category' => 'Cold Drinks', 'price' => '$7.25', 'orders' => 196, 'tone' => 'blue'],
            ['name' => 'Chocolate Mocha', 'category' => 'Coffee', 'price' => '$6.90', 'orders' => 168, 'tone' => 'brown'],
        ];

        $salesChart = [42, 58, 49, 73, 66, 84, 78];

        return view('dashboard', [
            'overview' => $overview,
            'salesSummary' => $salesSummary,
            'recentOrders' => $recentOrders,
            'popularProducts' => $popularProducts,
            'salesChart' => $salesChart,
        ]);
    }
}
