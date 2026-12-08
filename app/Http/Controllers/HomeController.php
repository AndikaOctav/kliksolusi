<?php

namespace App\Http\Controllers;

use App\Services\GuideService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly GuideService $guideService)
    {
    }

    public function index(): View
    {
        return view('welcome', [
            'categories' => $this->guideService->getActiveCategories(),
            'featuredGuides' => $this->guideService->getFeaturedGuides(6),
        ]);
    }

    public function about(): View
    {
        return view('tentang');
    }
}
