<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
        private readonly TicketService $ticketService,
    ) {
    }

    public function index(Request $request): View
    {
        $period = $request->query('periode') === '30d' ? '30d' : '7d';
        $days = $period === '30d' ? 30 : 7;
        $tableQuery = trim((string) $request->query('q', ''));

        return view('admin-dashboard', [
            'summary' => $this->analyticsService->getSummaryMetrics(),
            'topics' => $this->analyticsService->getTopSearchTopics($days, 5),
            'feedbacks' => $this->analyticsService->getLatestFeedbacks(4),
            'guides' => $this->analyticsService->getGuidePerformance($tableQuery),
            'ticketCounts' => $this->ticketService->getStatusCounts(),
            'period' => $period,
            'tableQuery' => $tableQuery,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $guides = $this->analyticsService->getGuidePerformance(trim((string) $request->query('q', '')));

        return response()->streamDownload(function () use ($guides) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Judul Panduan', 'Kategori', 'Total Dilihat', 'Membantu', 'Tidak Membantu', 'Estimasi (Menit)']);
            foreach ($guides as $guide) {
                fputcsv($out, [
                    $guide->title,
                    $guide->category?->name ?? '-',
                    $guide->view_count,
                    $guide->helpful_count,
                    $guide->unhelpful_count,
                    $guide->estimated_minutes,
                ]);
            }
            fclose($out);
        }, 'laporan-panduan-kliksolusi.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
