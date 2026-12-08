<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeedbackRequest;
use App\Models\Solution;
use App\Models\SolutionFeedback;
use App\Services\GuideService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function __construct(private readonly GuideService $guideService)
    {
    }

    public function store(StoreFeedbackRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $solution = Solution::with('category')->findOrFail($validated['solution_id']);

        SolutionFeedback::create([
            'solution_id' => $solution->id,
            'is_helpful' => (bool) $validated['is_helpful'],
            'note' => $validated['note'] ?? null,
        ]);

        if ($validated['is_helpful']) {
            $solution->increment('helpful_count');
        } else {
            $solution->increment('unhelpful_count');
        }

        return redirect()->route('konfirmasi-penilaian', [
            'slug' => $solution->slug,
        ]);
    }

    public function confirmation(Request $request): View
    {
        $slug = trim((string) $request->query('slug', ''));
        $solution = Solution::with('category')
            ->when($slug !== '', fn ($q) => $q->where('slug', $slug))
            ->first()
            ?? Solution::with('category')->firstOrFail();

        $relatedGuides = $this->guideService->getRelatedGuides($solution->category_id, $solution->id, 2);

        return view('konfirmasi-penilaian', [
            'solution' => $solution,
            'relatedGuides' => $relatedGuides,
        ]);
    }
}
