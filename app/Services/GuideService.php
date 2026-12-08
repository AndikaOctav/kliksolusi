<?php

namespace App\Services;

use App\Models\Category;
use App\Models\SearchLog;
use App\Models\Solution;
use App\Models\SolutionStep;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class GuideService
{
    public function getActiveCategories(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->withCount(['solutions' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')
            ->get();
    }

    public function getFeaturedGuides(int $limit = 6): Collection
    {
        return Solution::query()
            ->with('category')
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function createGuide(array $data, ?int $authorId = null): Solution
    {
        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug;
        $counter = 2;
        while (Solution::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $solution = Solution::create([
            'category_id' => $data['category_id'],
            'author_id' => $authorId,
            'title' => $data['title'],
            'slug' => $slug,
            'problem_summary' => $data['problem_summary'],
            'difficulty' => $data['difficulty'],
            'estimated_minutes' => $data['estimated_minutes'],
            'is_featured' => (bool) ($data['is_featured'] ?? true),
            'is_published' => true,
            'published_at' => now(),
        ]);

        foreach (array_values($data['steps']) as $idx => $step) {
            SolutionStep::create([
                'solution_id' => $solution->id,
                'step_number' => $idx + 1,
                'step_title' => $step['step_title'],
                'instruction' => $step['instruction'],
                'tip_text' => $step['tip_text'] ?: null,
                'illustration_caption' => $step['illustration_caption'] ?: ('Ilustrasi Langkah ' . ($idx + 1)),
                'icon_key' => $step['icon_key'] ?? 'doc',
            ]);
        }

        return $solution;
    }

    public function searchGuides(string $query = '', array $categorySlugs = [], array $difficulties = []): Collection
    {
        $builder = Solution::query()
            ->with('category')
            ->where('is_published', true);

        if ($query !== '') {
            $builder->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('problem_summary', 'like', "%{$query}%");
            });
        }

        if (! empty($categorySlugs)) {
            $builder->whereHas('category', fn ($q) => $q->whereIn('slug', $categorySlugs));
        }

        if (! empty($difficulties)) {
            $builder->whereIn('difficulty', $difficulties);
        }

        $results = $builder->orderByDesc('view_count')->get();

        if ($query !== '') {
            SearchLog::create([
                'query' => mb_substr($query, 0, 160),
                'results_count' => $results->count(),
            ]);
        }

        return $results;
    }

    public function paginateCatalog(string $query = '', string $categorySlug = 'all', string $sort = 'default', int $perPage = 6): LengthAwarePaginator
    {
        $builder = Solution::query()
            ->with('category')
            ->where('is_published', true);

        if ($query !== '') {
            $builder->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('problem_summary', 'like', "%{$query}%");
            });
        }

        if ($categorySlug !== '' && $categorySlug !== 'all') {
            $builder->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        match ($sort) {
            'duration-asc' => $builder->orderBy('estimated_minutes'),
            'title-asc' => $builder->orderBy('title'),
            default => $builder->orderByDesc('is_featured')->orderByDesc('id'),
        };

        return $builder->paginate($perPage)->withQueryString();
    }

    public function getGuideBySlug(?string $slug): Solution
    {
        $solution = Solution::query()
            ->with(['category', 'steps'])
            ->where('is_published', true)
            ->when($slug, fn ($q) => $q->where('slug', $slug))
            ->first();

        if (! $solution) {
            $solution = Solution::query()
                ->with(['category', 'steps'])
                ->where('is_published', true)
                ->firstOrFail();
        }

        $solution->increment('view_count');

        return $solution;
    }

    public function getRelatedGuides(int $categoryId, int $excludeSolutionId, int $limit = 2): Collection
    {
        return Solution::query()
            ->with('category')
            ->where('is_published', true)
            ->where('id', '!=', $excludeSolutionId)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$categoryId])
            ->orderByDesc('view_count')
            ->limit($limit)
            ->get();
    }
}
