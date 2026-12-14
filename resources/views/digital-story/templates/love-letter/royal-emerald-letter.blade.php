@include('digital-story.templates.love-letter.online-love-letter', [
    'story' => $story,
    'template' => $template ?? \App\Domains\DigitalStory\Enums\StoryTemplateKey::ROYAL_EMERALD_LETTER,
    'isDemo' => $isDemo ?? false,
    'themePreset' => 'royal_emerald_letter',
])
