<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Repositories\Contracts\MessageRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Constants\CommonConstant;

class DashboardController extends Controller
{
    protected $messages;

    public function __construct(MessageRepositoryInterface $messages)
    {
        $this->messages = $messages;
    }

    public function index()
    {
        try {
            $totalOrders = Order::count();
            $totalRevenue = Order::where('status', 'completed')
                ->sum('total_amount');
            $totalProducts = Product::count();
            $totalCustomers = User::count();

            // Doanh thu theo tháng (12 tháng gần nhất)
            $revenueByMonth = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
                ->where('status', 'completed')
                ->whereYear('created_at', date('Y'))
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->pluck('revenue', 'month');

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body' => [
                    'total_orders'   => $totalOrders,
                    'total_revenue'  => $totalRevenue,
                    'total_products' => $totalProducts,
                    'total_customers'=> $totalCustomers,
                    'revenue_by_month' => $revenueByMonth,
                ],
                'message' => null
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body' => null,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
