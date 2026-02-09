<?php

return [
    'name' => 'Vheeshal Parameswaran',
    'headline' => 'Software developer building clean, reliable web experiences.',
    'location' => null,
    'email' => null,
    'contact_to' => env('PORTFOLIO_CONTACT_TO', env('MAIL_FROM_ADDRESS')),

    'social' => [
        'github' => null,
        'linkedin' => null,
        'website' => null,
    ],

    'assets' => [
        'resume_pdf' => [
            'path' => base_path('assets/CV_Vheeshal (6) copy.pdf'),
            'download_name' => 'Vheeshal_Resume.pdf',
            'mime' => 'application/pdf',
        ],
        'profile_image' => [
            'path' => null,
            'mime' => null,
        ],
    ],

    'about' => [
        'summary' => [
            'Write a short bio here. Keep it to 2–3 paragraphs and focus on the work you want next.',
        ],
        'skills' => [
            'Languages' => ['PHP', 'JavaScript', 'TypeScript'],
            'Frameworks' => ['Laravel'],
            'Tools' => ['Git', 'MySQL'],
        ],
        'highlights' => [
            [
                'title' => 'Add your latest role or education',
                'subtitle' => 'Company / University',
                'dates' => 'YYYY — YYYY',
                'detail' => 'One-line impact statement.',
            ],
        ],
    ],

    'projects' => [
        [
            'title' => 'Project name',
            'description' => 'A concise 1–2 sentence description of the project and the outcome.',
            'tags' => ['Laravel', 'MySQL'],
            'links' => [
                'repo' => null,
                'demo' => null,
            ],
            'featured' => true,
        ],
    ],
];
