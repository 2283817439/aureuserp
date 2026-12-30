<?php

return [
    'title' => '按产品计算的容量',

    'form' => [
        'product' => '产品',
        'qty'     => '数量',
    ],

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => '添加产品容量',

                'notification' => [
                    'title' => '产品容量已创建',
                    'body'  => '产品容量已成功添加。',
                ],
            ],
        ],

        'columns' => [
            'product' => '产品',
            'qty'     => '数量',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '产品容量已更新',
                    'body'  => '产品容量已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '产品容量已删除',
                    'body'  => '产品容量已成功删除。',
                ],
            ],
        ],
    ],
];
