<?php

return [
    'navigation' => [
        'title' => '备注模型',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'  => '备注',
                    'color' => '颜色',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'    => '备注',
            'color'   => '颜色',
            'company' => '公司',
        ],
    ],
];
