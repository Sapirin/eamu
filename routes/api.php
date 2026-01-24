<?php

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/menu/main', function () {
    $menu = Menu::where('name', 'main')
        ->with(['nodes' => function ($q) {
            $q->whereNull('parent_id')
                ->orderBy('sort_order')
                ->with('childrenRecursive');
        }])
        ->firstOrFail();

    return response()->json($menu);
});


Route::get('/mockpage/{slug}', function (string $slug) {



    $slides = [
        [
            'id' => 1,
            'image' => 'https://scontent.fpnh20-1.fna.fbcdn.net/v/t39.30808-6/598241935_1296349532509324_3609811445836561640_n.jpg?stp=dst-jpg_s960x960_tt6&_nc_cat=104&ccb=1-7&_nc_sid=cc71e4&_nc_ohc=BQGW7sWSKs8Q7kNvwH5Q52W&_nc_oc=Adkd-ORXuYu5mhlrBZ0mPWHGAs9ZflWGyDurk2OTO_vipubOWtZPZrX9dZaqsIazIBE&_nc_zt=23&_nc_ht=scontent.fpnh20-1.fna&_nc_gid=jsy_nh5XPJYnyPr6f1lJPw&oh=00_AfqHTv65_PyswnabeBHPr0iXwE9m_Empk8OpOCre9kAEog&oe=6978D4BC',
            'alt' => 'University graduates throwing caps',
            'badge' => 'Admissions Open 2026',
            'title' => 'Forge Your Future as a Global Leader',
            'description' => 'Enterprise University equips you with the practical skills, global network, and innovative mindset needed to thrive in today’s business world.',
            'primaryBtn' => [
                'text' => 'Explore Programs',
                'link' => '/programs',
            ],
            'secondaryBtn' => [
                'text' => 'Virtual Tour',
                'link' => '/tour',
            ],
        ],
        [
            'id' => 2,
            'image' => 'https://scontent.fpnh20-1.fna.fbcdn.net/v/t39.30808-6/607571239_1310973051046972_4715601918386946767_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=127cfc&_nc_ohc=LJvzP9KwLNEQ7kNvwFNeZDv&_nc_oc=AdkKSw_dlrwfdzoE1r3ZtILh61lNGGNS-_tnk3LNGgGeAn35ghjMBGPikcjlRYjq8u8&_nc_zt=23&_nc_ht=scontent.fpnh20-1.fna&_nc_gid=3tQ-iIvcEAQXjaf_MAp1jQ&oh=00_AfrZ3WOSKPhO3i7RPQd41d6TanPgi0Tt_XrIVvT5NjL2OQ&oe=6978F575',
            'alt' => 'Students collaborating in a modern hub',
            'badge' => 'Research & Innovation',
            'title' => 'Where Innovation Meets Real-World Impactkk',
            'description' => 'Join cutting-edge research initiatives and engage with industry partners in our state-of-the-art business incubation hubs.',
            'primaryBtn' => [
                'text' => 'Our Research',
                'link' => '/research',
            ],
            'secondaryBtn' => [
                'text' => 'Meet Faculty',
                'link' => '/faculty',
            ],
        ],
    ];

    //
    $sections = [
        //news
        [
            'section_id' => 'hero_section',
            'slug' => 'news',
            'data' => [
                'title' => 'Latest University News',
                'subtitle' => 'Updates & Announcements',
                'image' => '/images/news-hero.jpg',
                'cta' => [
                    'label' => 'Read More',
                    'url' => '/news'
                ]
            ]
        ],
        //home
        [
            'section_id' => 'hero_slider',
            'slug' => 'home',
            'data' => [
                'title' => 'Welcome to EAMU',
                'description' => '',
                'slides' => $slides
            ]
        ],
        [
            'section_id' => 'welcome',
            'slug' => 'home',
            'data' => [
                'label' => 'Welcome to EAMU',
                'title' => 'Transforming Lives Through High-Quality Education',
                'description' => ' Located in one of ASEAN’s fastest-growing regions, EAMU is a vibrant community of learners, educators, and
            innovators. We empower students through high-quality, inclusive education and modern teaching approaches.
            Committed to employability, every undergraduate programme integrates real-world experience such as
            internships, live projects, and industry-aligned learning—preparing graduates for successful careers.
          ',
                'coreValues' => [
                    [
                        "title" => 'Recognised for Social Inclusion',
                        "description" => 'We pride ourselves on creating an inclusive environment where every student can access quality education and unlock their full potential.',
                        "icon" => 'Users',
                        "color" => 'bg-blue-50 text-blue-700'
                    ],
                    [
                        "title" => 'Focused on Employability',
                        "description" => '100% committed to career success. Every undergraduate programme integrates internships, live projects, and industry standards.',
                        "icon" => 'Briefcase',
                        "color" => 'bg-green-50 text-green-700'
                    ]
                ],
                 'youtube_id'=> 'AT0fiHxoVWM',
                 'p1'=> 'Join Us',
                 'p2'=> 'Summer 2026',
                 'status' => 'Study Exchange Programme',
                 'subh31' => 'UoW, UK Study Exchange:',
                 'subh32' => 'Your Global Journey Awaits',
                 'dub_description' => ' Hear from students around the world participating in the University of Wolverhampton’s Summer Study
              Exchange Programme. As a partner of UoW, EAMU Cambodia offers our students the wonderful opportunity to
              participate in this life-transforming experience.',
              'qoute' => 'A great way to step outside your comfort zone, adapt to new ways of thinking, and gain self-confidence while building global friendships.'

            ],
           
        ],
        [
            'section_id' => 'eamustudyegagementsliderover',
            'slug' => 'home',
            'data' => [
                'slides' => [
                    [
                        'title' => 'Global Programs',
                        'image' => '/images/slide-1.jpg'
                    ],
                    [
                        'title' => 'Modern Campus',
                        'image' => '/images/slide-2.jpg'
                    ]
                ]
            ]
        ],
        [
            'section_id' => 'latest_news',
            'slug' => 'home',
            'data' => [
                'slides' => [
                    [
                        'title' => 'Global Programs',
                        'image' => '/images/slide-1.jpg'
                    ],
                    [
                        'title' => 'Modern Campus',
                        'image' => '/images/slide-2.jpg'
                    ]
                ]
            ]
        ],

        [
            'section_id' => 'hero_1',
            'slug' => 'about',
            'data' => [
                'title' => 'About the University',
                'description' => 'East Asia Management University (EAMU) is dedicated to bridging the gap between academic theory and industry practice through a global lens.',
                'image' => '/images/about.jpg',
                'left_text' => 'Leading the Future of',
                'span' => 'Higher Education',
                'right_text' => 'in Cambodia',

            ]
        ],

        [
            'section_id' => 'hero_2',
            'slug' => 'welcome-address',
            'data' => [
                'title' => 'Welcome Address',
                'description' => 'Leading the future of transformation education in cambodia',
                'video_url' => 'https://youtube.com/example' //image or vdo 
            ]
        ],
        [
            'section_id' => 'founder',
            'slug' => 'welcome-address',
            'data' => [
                'title' => 'Welcome Address',
                'description' => 'Leading the future of transformation education in cambodia',
                'video_url' => 'https://youtube.com/example' //image or vdo 
            ]
        ],
        [
            'section_id' => 'professor',
            'slug' => 'welcome-address',
            'data' => [
                'title' => 'Welcome Address',
                'description' => 'Leading the future of transformation education in cambodia',
                'video_url' => 'https://youtube.com/example' //image or vdo 
            ]
        ],
        [
            'section_id' => 'transformation',
            'slug' => 'welcome-address',
            'data' => [
                'title' => 'Welcome Address',
                'description' => 'Leading the future of transformation education in cambodia',
                'video_url' => 'https://youtube.com/example' //image or vdo 
            ]
        ],

        //fuculty 
        [
            'section_id' => 'faculty',
            'slug' => 'faculty',
            'data' => [
                'title' => 'Our Distinguished Faculty',
                'description' => 'Learn from industry experts and world-class academics dedicated to shaping the next generation of global leaders in Cambodia.',
                'members' => [
                    ['name' => 'Prof. A', 'role' => 'Dean'],
                    ['name' => 'Prof. B', 'role' => 'Lecturer']
                ]
            ]
        ],

        [
            'section_id' => 'hero_5',
            'slug' => 'accounting',
            'data' => [
                'program' => 'Accounting',
                'duration' => '4 Years',
                'degree' => 'Bachelor'
            ]
        ],

        [
            'section_id' => 'hero_6',
            'slug' => 'accounting-finance',
            'data' => [
                'program' => 'Accounting & Finance',
                'duration' => '4 Years'
            ]
        ],

        [
            'section_id' => 'hero_7',
            'slug' => 'business-information-systems',
            'data' => [
                'program' => 'Business Information Systems'
            ]
        ],

        [
            'section_id' => 'hero_8',
            'slug' => 'business-management',
            'data' => [
                'program' => 'Business Management'
            ]
        ],

        [
            'section_id' => 'hero_9',
            'slug' => 'economics',
            'data' => [
                'program' => 'Economics'
            ]
        ],

        [
            'section_id' => 'hero_10',
            'slug' => 'finance',
            'data' => [
                'program' => 'Finance'
            ]
        ],

        [
            'section_id' => 'hero_11',
            'slug' => 'hospitality-tourism-management',
            'data' => [
                'program' => 'Hospitality & Tourism Management'
            ]
        ],

        [
            'section_id' => 'hero_12',
            'slug' => 'international-business',
            'data' => [
                'program' => 'International Business'
            ]
        ],

        [
            'section_id' => 'hero_13',
            'slug' => 'logistics-supply-chain-management',
            'data' => [
                'program' => 'Logistics & Supply Chain Management'
            ]
        ],

        [
            'section_id' => 'hero_14',
            'slug' => 'marketing',
            'data' => [
                'program' => 'Marketing'
            ]
        ],

        [
            'section_id' => 'hero_15',
            'slug' => 'mba-global-business',
            'data' => [
                'program' => 'MBA Global Business'
            ]
        ],

        [
            'section_id' => 'hero_16',
            'slug' => 'mba-leadership',
            'data' => [
                'program' => 'MBA Leadership'
            ]
        ],

        [
            'section_id' => 'hero_4',
            'slug' => 'english-class-preparatory',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 'vision_mission',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 's',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 'stats',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 'ready',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 'governance',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],
        [
            'section_id' => 'academic_board',
            'slug' => 'about',
            'data' => [
                'program' => 'English Preparatory Program'
            ]
        ],

        //
        [
            'section_id' => 'hero_17',
            'slug' => 'academic-calendar',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_18',
            'slug' => 'study-exchange',
            'data' => [
            ]
        ],
         [
            'section_id' => 'hero_19',
            'slug' => 'scholarship',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_20',
            'slug' => 'alumni',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_21',
            'slug' => 'internship',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_22',
            'slug' => 'ngs-learning-partnership',
            'data' => [
            ]
        ],
         [
            'section_id' => 'hero_23',
            'slug' => 'industry-partners',
            'data' => [
            ]
        ],
         [
            'section_id' => 'hero_24',
            'slug' => 'university-partners',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_25',
            'slug' => 'career-opportunity',
            'data' => [
            ]
        ],
        [
            'section_id' => 'hero_26',
            'slug' => 'news-and-updates',
            'data' => [
            ]
        ],

    ];

    // Filter sections by slug (important for CMS)
    $filteredSections = collect($sections)
        ->where('slug', $slug)
        ->values();

    return response()->json([
        'slug' => $slug,
        'sections' => $filteredSections,
    ]);
});
