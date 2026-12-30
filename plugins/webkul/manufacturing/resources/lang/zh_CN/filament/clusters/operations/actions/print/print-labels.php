<?php

return [
    'label' => '打印标签',

    'form' => [
        'fields' => [
            'quantity'      => '数量',
            'format'        => '格式',
            'quantity-type' => '打印数量',

            'quantity-type-options' => [
                'operation' => '工序数量',
                'custom'    => '自定义数量',
            ],

            'format-options' => [
                'dymo'       => 'Dymo',
                '2x7_price'  => '2x7 带价格',
                '4x7_price'  => '4x7 带价格',
                '4x12'       => '4x12',
                '4x12_price' => '4x12 带价格',
            ],
        ],
    ],
];
