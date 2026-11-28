<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Controllers;

use App\Domains\DigitalStory\Actions\SubmitCustomerIntakeAction;
use App\Domains\DigitalStory\Enums\OccasionDateMode;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Models\StoryOccasion;
use App\Domains\DigitalStory\Models\StoryTrack;
use App\Domains\DigitalStory\Requests\SubmitCustomerIntakeRequest;
use App\Domains\DigitalStory\Templates\StoryTemplateRegistry;
use App\Http\Controllers\Controller;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerIntakeController extends Controller
{
    /**
     * Display the self-service interactive intake form for the given unique order token.
     */
    public function show(string $token, StoryTemplateRegistry $templateRegistry): View
    {
        $story = DigitalStory::where('intake_token', $token)
            ->with(['media', 'occasion', 'track'])
            ->firstOrFail();

        if (! $story->canAcceptIntakeSubmission()) {
            return view('digital-story.intake.submitted', ['story' => $story]);
        }

        return view('digital-story.intake.form', [
            'story' => $story,
            'templates' => $templateRegistry->forType($story->story_type),
            'occasions' => StoryOccasion::ordered()->get(),
            'occasionDateModes' => OccasionDateMode::cases(),
            'tracks' => StoryTrack::ordered()->get(),
        ]);
    }

    /**
     * Handle self-service customer submission into DRAFT state awaiting admin validation.
     */
    public function store(
        SubmitCustomerIntakeRequest $request,
        string $token,
        SubmitCustomerIntakeAction $action
    ): RedirectResponse {
        $story = DigitalStory::where('intake_token', $token)->firstOrFail();

        try {
            $action->execute(
                story: $story,
                payload: $request->validated(),
                photos: $request->file('photos', []),
                audioFile: $request->file('audio_file'),
            );
        } catch (DomainException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('story.intake.submitted', ['token' => $token]);
    }

    /**
     * Show graceful confirmation page after customer submits or when link is already submitted.
     */
    public function submitted(string $token): View
    {
        $story = DigitalStory::where('intake_token', $token)->firstOrFail();

        return view('digital-story.intake.submitted', ['story' => $story]);
    }
}
