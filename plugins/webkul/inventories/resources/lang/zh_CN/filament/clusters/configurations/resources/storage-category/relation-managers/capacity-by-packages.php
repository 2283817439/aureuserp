<?php

return [
    'title' => '按包装计算的容量',

    'form' => [
        'package-type' => '包装类型',
        'qty'          => '数量',
    ],

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => '添加包装类型容量',

                'notification' => [
                    'title' => '包装类型容量已创建',
                    'body'  => '包装类型容量已成功添加。',
                ],
            ],
        ],

        'columns' => [
            'package-type' => '包装类型',
            'qty'          => '数量',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '包装类型容量已更新',
                    'body'  => '包装类型容量已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '包装类型容量已删除',
                    'body'  => '包装类型容量已成功删除。',
                ],
            ],
        ],
    ],
];
