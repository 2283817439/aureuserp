<?php

return [
    'title' => '标签',

    'navigation' => [
        'title' => '标签',
        'group' => '销售订单',
    ],

    'form' => [
        'fields' => [
            'name'  => '名称',
            'color' => '颜色',
        ],
    ],

    'table' => [
        'columns' => [
            'created-by' => '创建人',
            'name'       => '名称',
            'color'      => '颜色',
        ],
        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '产品标签已更新',
                    'body'  => '产品标签已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '产品标签已删除',
                    'body'  => '产品标签已成功删除。',
                ],
            ],
        ],
        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '产品标签已删除',
                    'body'  => '产品标签已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'  => '名称',
            'color' => '颜色',
        ],
    ],
];
