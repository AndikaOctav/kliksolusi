<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuideRequest;
use App\Services\GuideService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuideManagementController extends Controller
{
    public function __construct(private readonly GuideService $guideService)
    {
    }

    public function create(): View
    {
        return view('admin-panduan-create', [
            'categories' => $this->guideService->getActiveCategories(),
        ]);
    }

    public function store(StoreGuideRequest $request): RedirectResponse
    {
        $solution = $this->guideService->createGuide(
            $request->validated(),
            $request->user()?->id
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('guide_created', "Panduan \"{$solution->title}\" berhasil ditambahkan dan langsung tampil di halaman pengguna.");
    }
}
