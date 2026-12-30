<?php

return [
    'navigation' => [
        'title' => '产品',
    ],

    'tabs' => [
        'pos' => 'POS',
    ],

    'form' => [
        'sections' => [
            'point-of-sale' => [
                'title' => '收银台',

                'fields' => [
                    'available-in-pos'        => '可在收银台使用',
                    'available-in-pos-helper' => '使此产品在收银台终端可用。',
                    'categories'              => '收银台产品类别',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'point-of-sale' => [
                'title' => '收银台',

                'entries' => [
                    'available-in-pos' => '可在收银台使用',
                    'categories'       => '收银台产品类别',
                ],
            ],
        ],
    ],
];
