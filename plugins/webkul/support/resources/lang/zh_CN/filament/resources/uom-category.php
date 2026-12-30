<?php

return [
    'navigation' => [
        'title' => '计量单位类别',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name' => '名称',
                ],
            ],

            'uoms' => [
                'title' => '计量单位',

                'fields' => [
                    'uoms'     => '单位',
                    'type'     => '类型',
                    'name'     => '计量单位',
                    'ratio'    => '比率',
                    'rounding' => '舍入精度',
                ],

                'validations' => [
                    'missing-reference'          => '此类别应有参考计量单位。',
                    'multiple-references'        => '此类别应只有一个参考计量单位。',
                    'ratio-greater-than-zero'    => '计量单位的换算比率不能为零。',
                    'rounding-greater-than-zero' => '舍入精度必须严格为正数。',
                ],

                'actions' => [
                    'add' => '添加单位',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'uoms'       => '计量单位',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '计量单位类别已更新',
                    'body'  => '计量单位类别已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '计量单位类别已删除',
                    'body'  => '计量单位类别已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '计量单位类别已删除',
                    'body'  => '这些计量单位类别已成功删除。',
                ],
            ],
        ],
    ],
];
