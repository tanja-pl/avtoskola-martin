<?php

return [

    /*
    | Official MVR source file used by `php artisan theory:import`.
    */
    'source_path' => storage_path('app/theory-import/prasanjaMK.htm'),

    'image_directory' => 'images/theory',

    /*
    | School exam rules. Duration and pass threshold are configurable because
    | they are not published on the Avtoskola Martin website.
    */
    'duration_minutes' => (int) env('THEORY_DURATION_MINUTES', 45),
    'pass_percent' => (int) env('THEORY_PASS_PERCENT', 90),
    'allow_review' => (bool) env('THEORY_ALLOW_REVIEW', true),
    'show_correct_answers' => (bool) env('THEORY_SHOW_CORRECT_ANSWERS', true),
    'shuffle_questions' => (bool) env('THEORY_SHUFFLE_QUESTIONS', true),
    'shuffle_answers' => (bool) env('THEORY_SHUFFLE_ANSWERS', true),

    /*
    | Practice tests follow the published question counts on the school site
    | where those counts exist. AM is configurable because the site does not
    | publish an AM test length. BE and CE have no theory tests.
    */
    'categories' => [
        'AM' => [
            'label' => 'AM',
            'tags' => ['М', 'Ф', 'Г'],
            'question_count' => 20,
        ],
        'A1' => [
            'label' => 'A1',
            'tags' => ['А', 'A1'],
            'question_count' => 28,
        ],
        'A2' => [
            'label' => 'A2',
            'tags' => ['А', 'A1'],
            'question_count' => 28,
        ],
        'A' => [
            'label' => 'A',
            'tags' => ['А', 'A1'],
            'question_count' => 28,
            'combination_bank' => 'A',
        ],
        'B' => [
            'label' => 'Б',
            'tags' => ['Б'],
            'question_count' => 31,
            'combination_bank' => 'B',
        ],
        'B_AUTO' => [
            'label' => 'Б автоматски',
            'tags' => ['Б'],
            'question_count' => 31,
            'combination_bank' => 'B',
        ],
        'C' => [
            'label' => 'Ц',
            'tags' => ['Ц', 'Ц1'],
            'question_count' => 12,
            'combination_bank' => 'C',
        ],
        'D' => [
            'label' => 'Д',
            'tags' => ['Д', 'Д1'],
            'question_count' => 18,
            'combination_bank' => 'D',
        ],
    ],

    /*
    | Official question-position ranges, keyed by official_number.
    | Category B position 4 may repeat because 18 questions must fill 25 tests.
    | Category A uses the B ranges except B positions 19, 24, and 28.
    */
    'combination_banks' => [
        'A' => [
            'combination_count' => 25,
            'positions' => [
                1 => [1, 25],
                2 => [26, 50],
                3 => [51, 75],
                4 => [601, 618],
                5 => [619, 636],
                6 => [91, 108],
                7 => [109, 126],
                8 => [127, 144],
                9 => [145, 162],
                10 => [163, 180],
                11 => [181, 198],
                12 => [199, 223],
                13 => [224, 241],
                14 => [242, 259],
                15 => [260, 277],
                16 => [278, 295],
                17 => [296, 313],
                18 => [314, 331],
                19 => [350, 367],
                20 => [368, 385],
                21 => [386, 405],
                22 => [406, 425],
                23 => [446, 465],
                24 => [466, 485],
                25 => [486, 505],
                26 => [526, 550],
                27 => [551, 575],
                28 => [576, 600],
            ],
        ],
        'B' => [
            'combination_count' => 25,
            'positions' => [
                1 => [1, 25],
                2 => [26, 50],
                3 => [51, 75],
                4 => [601, 618],
                5 => [619, 636],
                6 => [91, 108],
                7 => [109, 126],
                8 => [127, 144],
                9 => [145, 162],
                10 => [163, 180],
                11 => [181, 198],
                12 => [199, 223],
                13 => [224, 241],
                14 => [242, 259],
                15 => [260, 277],
                16 => [278, 295],
                17 => [296, 313],
                18 => [314, 331],
                19 => [332, 349],
                20 => [350, 367],
                21 => [368, 385],
                22 => [386, 405],
                23 => [406, 425],
                24 => [426, 445],
                25 => [446, 465],
                26 => [466, 485],
                27 => [486, 505],
                28 => [506, 525],
                29 => [526, 550],
                30 => [551, 575],
                31 => [576, 600],
            ],
        ],
        'C' => [
            'combination_count' => 10,
            'positions' => [
                1 => [637, 646],
                2 => [647, 656],
                3 => [657, 666],
                4 => [667, 676],
                5 => [677, 686],
                6 => [687, 696],
                7 => [697, 706],
                8 => [707, 716],
                9 => [717, 726],
                10 => [727, 736],
                11 => [737, 746],
                12 => [747, 756],
            ],
        ],
        'D' => [
            'combination_count' => 10,
            'positions' => [
                1 => [757, 766],
                2 => [767, 776],
                3 => [777, 786],
                4 => [787, 796],
                5 => [797, 806],
                6 => [807, 816],
                7 => [817, 826],
                8 => [827, 836],
                9 => [837, 846],
                10 => [847, 856],
                11 => [857, 866],
                12 => [867, 876],
                13 => [877, 886],
                14 => [887, 896],
                15 => [897, 906],
                16 => [907, 916],
                17 => [917, 926],
                18 => [927, 936],
            ],
        ],
    ],

];
