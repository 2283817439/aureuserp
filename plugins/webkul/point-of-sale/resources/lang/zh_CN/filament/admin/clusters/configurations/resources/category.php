<?php

return [
    'navigation' => [
        'title' => '收银台产品类别',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'    => '名称',
                    'parent'  => '上级类别',
                    'company' => '公司',
                    'color'   => '颜色',
                    'image'   => '图片',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'         => '名称',
                    'parent-name'  => '上级类别',
                    'color'        => '颜色',
                    'company-name' => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'    => '名称',
            'parent'  => '上级类别',
            'color'   => '颜色',
            'company' => '公司',
        ],

        'groups' => [
            'parent' => '上级类别',
        ],
    ],
];
