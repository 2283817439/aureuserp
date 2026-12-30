<?php

return [
    'navigation' => [
        'title' => '类别',
        'group' => '产品',
    ],

    'form' => [
        'sections' => [
            'inventory' => [
                'title' => '库存',

                'fieldsets' => [
                    'logistics' => [
                        'title' => '物流',

                        'fields' => [
                            'routes' => '路线',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'inventory' => [
                'title' => '库存',

                'subsections' => [
                    'logistics' => [
                        'title' => '物流',

                        'entries' => [
                            'routes'     => '仓库路线',
                            'route_name' => '路线名称',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
