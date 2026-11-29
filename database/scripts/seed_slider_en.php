<?php

use App\Models\SiteMedia;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$map = [
    'Hero Main' => [
        'badge_text_en' => 'One community — one resolve — service and progress',
        'headline_en' => 'Shri Ram Phoolmali Samaj Kalyan Samiti',
        'subtitle_en' => 'A shared effort for unity, dignity and community welfare',
        'cta_text_en' => 'Become a member',
    ],
    'Hero 1' => [
        'badge_text_en' => 'One community — one resolve — service and progress',
        'headline_en' => 'Shri Ram Phoolmali Samaj Kalyan Samiti',
        'subtitle_en' => 'Welfare through education, support and community service',
        'cta_text_en' => 'Become a member',
    ],
    'Hero 2' => [
        'badge_text_en' => 'From unity comes organisation and service',
        'headline_en' => 'Unity and dignity of the community',
        'subtitle_en' => 'Programmes, meetings and shared effort for everyone',
        'cta_text_en' => 'Learn more',
    ],
    'Hero 3' => [
        'badge_text_en' => 'Transparency and service are our base',
        'headline_en' => 'Support for every family',
        'subtitle_en' => 'Help for those in need, youth growth and community support',
        'cta_text_en' => 'See projects',
    ],
    'Hero 4' => [
        'badge_text_en' => 'Shared resolve of the community',
        'headline_en' => 'Temple building and community service',
        'subtitle_en' => 'Together for service, dignity and cooperation',
        'cta_text_en' => 'Contact us',
    ],
];

foreach ($map as $title => $fields) {
    SiteMedia::query()->where('title', $title)->where('type', 'slider')->update($fields);
}

echo 'updated='.SiteMedia::query()->where('type', 'slider')->whereNotNull('headline_en')->count().PHP_EOL;
