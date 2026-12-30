<?php

return [
    'notification' => [
        'title' => '产品已更新',
        'body'  => '产品已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印标签',

            'form' => [
                'fields' => [
                    'quantity' => '标签数量',
                    'format'   => '格式',

                    'format-options' => [
                        'dymo'       => 'Dymo',
                        '2x7_price'  => '2x7 带价格',
                        '4x7_price'  => '4x7 带价格',
                        '4x12'       => '4x12',
                        '4x12_price' => '4x12 带价格',
                    ],
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'title' => '产品已删除',
                'body'  => '产品已成功删除。',
            ],
        ],
    ],
];
