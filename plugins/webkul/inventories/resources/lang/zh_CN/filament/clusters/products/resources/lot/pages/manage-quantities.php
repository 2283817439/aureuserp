<?php

return [
    'title' => '库位',

    'table' => [
        'columns' => [
            'product'          => '产品',
            'location'         => '库位',
            'storage-category' => '存储类别',
            'quantity'         => '数量',
            'package'          => '包装',
            'on-hand'          => '现有数量',
            'unit'             => '单位',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '数量已删除',
                    'body'  => '数量已成功删除。',
                ],
            ],
        ],
    ],
];
