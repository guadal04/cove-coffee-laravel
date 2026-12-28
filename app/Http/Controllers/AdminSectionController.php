<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSectionController extends Controller
{
    private const SECTIONS = [
        'orders' => ['Orders', 'Manage incoming orders and follow each cup from checkout to handoff.', '1,248 orders', ['#CC-1048', 'Olivia Martin', 'Cappuccino, Croissant', 'Dec 18, 2026', '$18.50', 'Paid', 'Completed'], ['#CC-1047', 'Noah Williams', 'Caramel Latte', 'Dec 18, 2026', '$6.75', 'Paid', 'Preparing'], ['#CC-1046', 'Emma Thompson', 'Americano, Blueberry Muffin', 'Dec 18, 2026', '$14.25', 'Pending', 'Pending']],
        'products' => ['Products', 'A considered menu of house favorites and seasonal pours.', '48 products', ['Classic Cappuccino', 'Coffee', 'Double espresso with silky steamed milk', '$5.50', '284 orders', 'Available'], ['Caramel Latte', 'Coffee', 'House espresso, caramel and steamed milk', '$6.75', '231 orders', 'Available'], ['Vanilla Cold Brew', 'Cold Drinks', 'Slow steeped for a naturally smooth finish', '$7.25', '196 orders', 'Low stock']],
        'categories' => ['Categories', 'Keep your menu thoughtfully organized.', '8 categories', ['Espresso Bar', '12 products', 'Classic daily favorites', 'Active'], ['Cold Drinks', '9 products', 'Slow pours and seasonal refreshers', 'Active'], ['Bakery', '11 products', 'Fresh bakes for the counter', 'Active']],
        'customers' => ['Customers', 'Get to know the regulars who make Cove feel like Cove.', '856 customers', ['Olivia Martin', 'olivia.m@example.com', '24 visits', '$386.50', 'Regular'], ['Noah Williams', 'noah.w@example.com', '18 visits', '$241.00', 'Regular'], ['Emma Thompson', 'emma.t@example.com', '12 visits', '$178.25', 'New']],
        'delivery' => ['Delivery Management', 'A clear view of orders on their way to the neighborhood.', '18 on the way', ['#CC-1045', 'Liam Anderson', 'Harbor District', '12 min', '$21.40', 'Courier assigned'], ['#CC-1042', 'Ava Robinson', 'Old Town', '18 min', '$16.75', 'Preparing'], ['#CC-1039', 'Ethan Clark', 'West Cove', 'Delivered', '$12.50', 'Completed']],
        'payments' => ['Payments', 'Review sample payment activity across the shop.', '$24,680 sales', ['#CC-1048', 'Olivia Martin', 'Dec 18, 2026', '$18.50', 'Card', 'Paid'], ['#CC-1047', 'Noah Williams', 'Dec 18, 2026', '$6.75', 'Card', 'Paid'], ['#CC-1046', 'Emma Thompson', 'Dec 18, 2026', '$14.25', 'Cash', 'Pending']],
        'reports' => ['Sales Reports', 'A useful snapshot of your shop’s recent performance.', 'Dec 2026', ['Gross sales', '$24,680', '+16.7%', 'vs. previous month'], ['Orders fulfilled', '1,116', '+9.2%', 'vs. previous month'], ['Average order', '$19.78', '+4.1%', 'vs. previous month']],
        'settings' => ['Settings', 'Manage the details customers see across the Cove Coffee experience.', 'Shop profile', ['Shop details', 'Opening hours', 'Menu preferences', 'Notifications']],
    ];

    public function __invoke(Request $request, string $section): View
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        return view('admin.section', ['section' => $section, 'data' => self::SECTIONS[$section]]);
    }
}
