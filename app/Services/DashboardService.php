<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Deal;
use App\Models\User;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats(): array
    {
        return Cache::remember('dashboard_stats', 300, function () {
            return [
                'total_leads' => Lead::count(),
                'total_contacts' => Contact::count(),
                'total_companies' => Company::count(),
                'total_deals' => Deal::count(),
                'active_deals_value' => Deal::whereNotIn('stage', ['closed_won', 'closed_lost'])->sum('value'),
                'won_deals_value' => Deal::where('stage', 'closed_won')->sum('value'),
                'conversion_rate' => $this->calculateConversionRate(),
                'open_tasks' => Task::whereNotIn('status', ['completed', 'cancelled'])->count(),
                'overdue_tasks' => Task::where('due_date', '<', now())
                    ->whereNotIn('status', ['completed', 'cancelled'])->count(),
            ];
        });
    }

    public function getLeadsByStatus(): array
    {
        return Lead::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getSalesFunnel(): array
    {
        $stages = ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'];
        $result = [];

        foreach ($stages as $stage) {
            $data = Deal::where('stage', $stage)
                ->selectRaw('COUNT(*) as count, COALESCE(SUM(value), 0) as value')
                ->first();
            $result[] = [
                'stage' => $stage,
                'label' => ucwords(str_replace('_', ' ', $stage)),
                'count' => (int) $data->count,
                'value' => (float) $data->value,
            ];
        }

        return $result;
    }

    public function getMonthlyRevenue(int $year = null): array
    {
        $year = $year ?? (int) date('Y');
        $months = [];

        for ($m = 1; $m <= 12; $m++) {
            $revenue = Deal::where('stage', 'closed_won')
                ->whereYear('actual_close_date', $year)
                ->whereMonth('actual_close_date', $m)
                ->sum('value');

            $months[] = [
                'month' => $m,
                'label' => date('M', mktime(0, 0, 0, $m, 1)),
                'revenue' => (float) $revenue,
            ];
        }

        return $months;
    }

    public function getTopPerformers(int $limit = 5): array
    {
        return User::select('users.id', 'users.name', 'users.email')
            ->selectRaw('COUNT(deals.id) as deals_won')
            ->selectRaw('COALESCE(SUM(deals.value), 0) as total_revenue')
            ->leftJoin('deals', function ($join) {
                $join->on('users.id', '=', 'deals.assigned_to')
                     ->where('deals.stage', '=', 'closed_won');
            })
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getRecentActivity(int $limit = 10): array
    {
        return \Spatie\Activitylog\Models\Activity::with('causer')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn($activity) => [
                'id' => $activity->id,
                'description' => $activity->description,
                'subject_type' => class_basename($activity->subject_type ?? ''),
                'causer' => $activity->causer?->name ?? 'System',
                'created_at' => $activity->created_at->diffForHumans(),
            ])
            ->toArray();
    }

    private function calculateConversionRate(): float
    {
        $totalQualified = Lead::whereIn('status', ['qualified', 'proposal', 'won', 'lost'])->count();
        if ($totalQualified === 0) return 0;

        $won = Lead::where('status', 'won')->count();
        return round(($won / $totalQualified) * 100, 1);
    }
}
