@include('digital-story.templates.love-letter.online-love-letter', [
    'story' => $story,
    'template' => $template ?? \App\Domains\DigitalStory\Enums\StoryTemplateKey::MAJA_BOTANICAL,
    'isDemo' => $isDemo ?? false,
    'themePreset' => 'maja_botanical',
])
