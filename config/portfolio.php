<?php

return [
    'name' => 'Vheeshal Parameswaran',
    'headline' => 'Software Engineering Student | Aspiring Intern (March 2026 - Aug 2026)',
    'location' => 'Johor Bahru, Malaysia',
    'email' => 'vheeshal2@gmail.com',
    'contact_to' => env('PORTFOLIO_CONTACT_TO', 'vheeshal2@gmail.com'),

    'social' => [
        'github' => 'https://github.com/Vheeshal24',
        'linkedin' => 'https://www.linkedin.com/in/vheeshal-parameswaran',
        'website' => null,
    ],

    'assets' => [
        'resume_pdf' => [
            'path' => base_path('assets/CV_Vheeshal (6) copy.pdf'),
            'download_name' => 'Vheeshal_Resume.pdf',
            'mime' => 'application/pdf',
        ],
        'profile_image' => [
            'path' => null, // User can upload to storage/app/public or public/images
            'mime' => null,
        ],
    ],

    'about' => [
        'summary' => [
            'A Final Year Undergraduate Degree in Computer Science major in Software Engineering student at University of Malaysia of Pahang Al-Sultan Abdullah (UMPSA).',
            'I have immerse knowledge of Python & Java programming language and hands-on experience with mobile and web application frameworks such as Flutter, Laravel and Bootstrap.',
            'Actively seeking for a 6-month internship from March 2026 until August 2026 that will allow me to learn and acquire extensive knowledge and experience while effectively performing my duties.',
        ],
        'skills' => [
            'Languages' => ['Python', 'Java', 'HTML', 'PHP', 'JavaScript', 'SQL'],
            'Frameworks' => ['Flutter', 'Laravel', 'Bootstrap', 'Quarkus', 'Stripe'],
            'Tools' => ['Git', 'Postman', 'Newman', 'Kogito', 'OpenAPI'],
        ],
        'highlights' => [
            [
                'title' => 'Software Developer Intern',
                'subtitle' => 'SIM IT SDN BHD, Johor Bahru',
                'dates' => 'March 2023 - August 2023',
                'detail' => 'Developed RESTful APIs using Quarkus & OpenAPI, conducted unit testing, and implemented BPMN workflows.',
            ],
            [
                'title' => 'Bachelor of Computer Science (Software Engineering)',
                'subtitle' => 'UMPSA',
                'dates' => 'Oct 2023 - Present',
                'detail' => 'Current CGPA: 3.61',
            ],
            [
                'title' => 'Diploma in Computer Science',
                'subtitle' => 'UMPSA',
                'dates' => 'Aug 2021 - Aug 2023',
                'detail' => 'Final CGPA: 3.67',
            ],
        ],
    ],

    'projects' => [
        [
            'title' => 'DocuNexus (FYP)',
            'description' => 'AI-Powered Document Scanner Application using Flutter, Firebase, and ML Kit. Features OCR, Text-to-Speech, and Document Locking.',
            'tags' => ['Flutter', 'Firebase', 'ML Kit', 'OCR'],
            'links' => [
                'repo' => null,
                'demo' => null,
            ],
            'featured' => true,
        ],
        [
            'title' => 'Gig Workers & Workshop Management App',
            'description' => 'Mobile-first Flutter application with Payroll Module integration using Stripe and Firebase Cloud Functions.',
            'tags' => ['Flutter', 'Stripe', 'Firebase', 'Cloud Functions'],
            'links' => [
                'repo' => null,
                'demo' => null,
            ],
            'featured' => true,
        ],
    ],
];
