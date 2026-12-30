<?php

return [
    'label'                     => '退货',
    'return-of-return-disabled' => '库存作业设置中已关闭退回退货功能。',

    'modal' => [
        'form' => [
            'columns' => [
                'product'                 => '产品',
                'quantity'                => '数量',
                'uom'                     => '计量单位',
                'excess-quantity-tooltip' => '要退回的数量大于剩余可退数量。',
            ],
        ],
    ],

    'notification' => [
        'no-products' => [
            'body' => '没有可退货的产品（只有状态为已完成且尚未全部退货的行才能退货）。',
        ],
        'no-quantities' => [
            'body' => '请至少指定一个非零数量。',
        ],
    ],
];
