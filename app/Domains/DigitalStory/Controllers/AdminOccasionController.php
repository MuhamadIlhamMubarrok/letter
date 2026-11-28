<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Controllers;

use App\Domains\DigitalStory\Actions\CreateStoryOccasionAction;
use App\Domains\DigitalStory\Actions\DeleteStoryOccasionAction;
use App\Domains\DigitalStory\Actions\UpdateStoryOccasionAction;
use App\Domains\DigitalStory\Enums\OccasionDateMode;
use App\Domains\DigitalStory\Models\StoryOccasion;
use App\Domains\DigitalStory\Requests\StoreStoryOccasionRequest;
use App\Domains\DigitalStory\Requests\UpdateStoryOccasionRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOccasionController extends Controller
{
    /**
     * Display the occasion categories management page.
     */
    public function index(): View
    {
        return view('digital-story.admin.occasions', [
            'occasions' => StoryOccasion::withCount('stories')->ordered()->get(),
            'dateModes' => OccasionDateMode::cases(),
        ]);
    }

    /**
     * Store a new occasion category.
     */
    public function store(StoreStoryOccasionRequest $request, CreateStoryOccasionAction $action): JsonResponse|RedirectResponse
    {
        $occasion = $action->execute($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Kategori [{$occasion->name}] berhasil ditambahkan.",
                'occasion' => $occasion->toSnapshotArray(),
            ], 201);
        }

        return redirect()->back()->with('success', "Kategori [{$occasion->name}] berhasil ditambahkan.");
    }

    /**
     * Update an existing occasion category.
     */
    public function update(UpdateStoryOccasionRequest $request, StoryOccasion $occasion, UpdateStoryOccasionAction $action): JsonResponse|RedirectResponse
    {
        $updated = $action->execute($occasion, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Kategori [{$updated->name}] berhasil diperbarui.",
                'occasion' => $updated->toSnapshotArray(),
            ]);
        }

        return redirect()->back()->with('success', "Kategori [{$updated->name}] berhasil diperbarui.");
    }

    /**
     * Delete an occasion category.
     */
    public function destroy(Request $request, StoryOccasion $occasion, DeleteStoryOccasionAction $action): JsonResponse|RedirectResponse
    {
        $name = $occasion->name;
        $action->execute($occasion);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Kategori [{$name}] berhasil dihapus.",
            ]);
        }

        return redirect()->back()->with('success', "Kategori [{$name}] berhasil dihapus.");
    }
}
