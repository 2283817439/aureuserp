<?php

return [
    'navigation' => [
        'title' => '楼层',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'                => '名称',
                    'company'             => '公司',
                    'background-color'    => '背景颜色',
                    'background-image'    => '背景图片',
                    'configs'             => '收银台',
                    'configs-helper-text' => '使用此楼层的餐厅模式终端。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'             => '名称',
                    'background-color' => '背景颜色',
                    'company-name'     => '公司',
                    'configs'          => '收银台',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'             => '名称',
            'tables'           => '餐桌',
            'configs'          => '收银台',
            'background-color' => '背景颜色',
            'company'          => '公司',
        ],
    ],
];
