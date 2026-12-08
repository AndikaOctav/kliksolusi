<?php

namespace App\Http\Controllers;

use App\Services\GuideService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function __construct(private readonly GuideService $guideService)
    {
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $selectedCategories = array_filter((array) $request->query('kategori', []));
        $selectedLevels = array_filter((array) $request->query('tingkat', []));

        $categories = $this->guideService->getActiveCategories();
        $results = $this->guideService->searchGuides($query, $selectedCategories, $selectedLevels);

        return view('hasil-pencarian', [
            'query' => $query,
            'categories' => $categories,
            'results' => $results,
            'selectedCategories' => $selectedCategories,
            'selectedLevels' => $selectedLevels,
        ]);
    }

    public function catalog(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', 'all'));
        $sort = trim((string) $request->query('urut', 'default'));

        $categories = $this->guideService->getActiveCategories();
        $guides = $this->guideService->paginateCatalog($query, $categorySlug, $sort, 6);

        return view('katalog', [
            'categories' => $categories,
            'guides' => $guides,
            'query' => $query,
            'categorySlug' => $categorySlug,
            'sort' => $sort,
            'totalPublished' => $categories->sum('solutions_count'),
        ]);
    }

    public function show(?string $slug = null): View
    {
        $guide = $this->guideService->getGuideBySlug($slug);

        return view('panduan-detail', [
            'guide' => $guide,
        ]);
    }
}
