<?php

namespace App\Services;

use App\Models\Category;
use App\Models\SearchLog;
use App\Models\Solution;
use App\Models\SolutionFeedback;
use App\Models\VolunteerTicket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getSummaryMetrics(): array
    {
        $totalViews = (int) Solution::sum('view_count');
        $totalGuides = Solution::where('is_published', true)->count();
        $totalCategories = Category::where('is_active', true)->count();
        $helpful = (int) Solution::sum('helpful_count');
        $unhelpful = (int) Solution::sum('unhelpful_count');
        $totalVotes = $helpful + $unhelpful;
        $helpfulRatio = $totalVotes > 0 ? round(($helpful / $totalVotes) * 100, 1) : 0.0;
        $waitingTickets = VolunteerTicket::where('status', 'menunggu')->count();

        return [
            'total_views' => $totalViews,
            'total_guides' => $totalGuides,
            'total_categories' => $totalCategories,
            'helpful_ratio' => $helpfulRatio,
            'total_votes' => $totalVotes,
            'waiting_tickets' => $waitingTickets,
        ];
    }

    public function getTopSearchTopics(int $days = 7, int $limit = 5): array
    {
        $logs = SearchLog::query()
            ->select('query', DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('query')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();

        if ($logs->isEmpty()) {
            $topSolutions = Solution::query()
                ->where('is_published', true)
                ->orderByDesc('view_count')
                ->limit($limit)
                ->get();

            $max = max(1, (int) ($topSolutions->first()?->view_count ?? 1));

            return $topSolutions->map(fn ($s) => [
                'label' => $s->title,
                'count' => (int) $s->view_count,
                'unit' => 'dilihat',
                'percent' => (int) round(($s->view_count / $max) * 100),
            ])->all();
        }

        $max = max(1, (int) ($logs->first()->total ?? 1));

        return $logs->map(fn ($row) => [
            'label' => $row->query,
            'count' => (int) $row->total,
            'unit' => 'pencarian',
            'percent' => (int) round(($row->total / $max) * 100),
        ])->all();
    }

    public function getLatestFeedbacks(int $limit = 4): Collection
    {
        return SolutionFeedback::query()
            ->with('solution')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getGuidePerformance(string $query = ''): Collection
    {
        return Solution::query()
            ->with('category')
            ->where('is_published', true)
            ->when($query !== '', fn ($q) => $q->where('title', 'like', "%{$query}%"))
            ->orderByDesc('view_count')
            ->get();
    }
}
