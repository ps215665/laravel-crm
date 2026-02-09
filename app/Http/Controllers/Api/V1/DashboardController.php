<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'stats' => $this->dashboardService->getStats(),
            'leads_by_status' => $this->dashboardService->getLeadsByStatus(),
            'sales_funnel' => $this->dashboardService->getSalesFunnel(),
            'monthly_revenue' => $this->dashboardService->getMonthlyRevenue(),
            'top_performers' => $this->dashboardService->getTopPerformers(),
            'recent_activity' => $this->dashboardService->getRecentActivity(),
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json(['data' => $this->dashboardService->getStats()]);
    }

    public function salesFunnel(): JsonResponse
    {
        return response()->json(['data' => $this->dashboardService->getSalesFunnel()]);
    }

    public function monthlyRevenue(Request $request): JsonResponse
    {
        $year = $request->input('year', date('Y'));
        return response()->json(['data' => $this->dashboardService->getMonthlyRevenue((int) $year)]);
    }

    public function topPerformers(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 5);
        return response()->json(['data' => $this->dashboardService->getTopPerformers((int) $limit)]);
    }
}
