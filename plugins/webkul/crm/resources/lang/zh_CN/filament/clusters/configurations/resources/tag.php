<?php

return [
    'model-label'        => '标签',
    'plural-model-label' => '标签',

    'navigation' => [
        'title' => '标签',
        'group' => '销售管道',
    ],

    'form' => [
        'fields' => [
            'name'  => '标签名称',
            'color' => '颜色',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '标签名称',
            'color'      => '颜色',
            'created-by' => '创建人',
            'created-at' => '创建时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '标签已更新',
                    'body'  => '标签已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '标签已删除',
                    'body'  => '标签已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'  => '标签名称',
            'color' => '颜色',
        ],
    ],
];
