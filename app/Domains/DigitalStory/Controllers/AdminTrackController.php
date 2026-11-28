<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Controllers;

use App\Domains\DigitalStory\Actions\CreateStoryTrackAction;
use App\Domains\DigitalStory\Actions\DeleteStoryTrackAction;
use App\Domains\DigitalStory\Models\StoryTrack;
use App\Domains\DigitalStory\Requests\StoreStoryTrackRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTrackController extends Controller
{
    /**
     * Display reusable music track library management page.
     */
    public function index(): View
    {
        return view('digital-story.admin.tracks', [
            'tracks' => StoryTrack::withCount('stories')->ordered()->get(),
        ]);
    }

    /**
     * Store a new reusable track in the library.
     */
    public function store(StoreStoryTrackRequest $request, CreateStoryTrackAction $action): JsonResponse|RedirectResponse
    {
        $track = $action->execute($request->validated(), $request->file('audio_file'));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Lagu [{$track->display_title}] berhasil disimpan ke Pustaka Musik.",
                'track' => $track->toPickerArray(),
            ], 201);
        }

        return redirect()->back()->with('success', "Lagu [{$track->display_title}] berhasil disimpan ke Pustaka Musik.");
    }

    /**
     * Remove a track from the reusable library.
     */
    public function destroy(Request $request, StoryTrack $track, DeleteStoryTrackAction $action): JsonResponse|RedirectResponse
    {
        $label = $track->display_title;
        $action->execute($track);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Lagu [{$label}] berhasil dihapus dari Pustaka Musik.",
            ]);
        }

        return redirect()->back()->with('success', "Lagu [{$label}] berhasil dihapus dari Pustaka Musik.");
    }
}
