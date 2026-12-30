<?php

return [
    'label' => '标签',

    'form' => [
        'fields' => [
            'type'          => '标签类型',
            'quantity'      => '数量',
            'format'        => '格式',
            'layout'        => '标签布局',
            'quantity-type' => '打印数量',
            'quantity'      => '数量',

            'quantity-type-options' => [
                'operation' => '工序数量',
                'custom'    => '自定义数量',
                'per-slot'  => '每批次/序列号一个',
                'per-unit'  => '每单位一个',
            ],

            'type-options' => [
                'product' => '产品标签',
                'lot'     => '批次/序列号标签',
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
