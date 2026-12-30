<?php

return [
    'label'             => '验证',
    'modal-heading'     => '创建补货单？',
    'modal-description' => '如剩余产品将稍后处理，则创建补货单；否则不生成补货单。',

    'extra-modal-footer-actions' => [
        'no-backorder' => [
            'label' => '无补货',
        ],
    ],

    'notification' => [
        'error' => [
            'title' => '验证失败',
        ],

        'warning' => [
            'lines-missing' => [
                'title' => '没有预留数量',
                'body'  => '该调拨没有预留数量。',
            ],

            'no-quantities-reserved' => [
                'title' => '没有预留数量',
                'body'  => '该调拨没有预留数量。',
            ],

            'lot-missing' => [
                'title' => '供应批次/序列号',
                'body'  => '您需要为产品 :products 提供批次/序列号。',
            ],

            'serial-qty' => [
                'title' => '序列号已被分配',
                'body'  => '该序列号已分配给其他产品。',
            ],

            'partial-package' => [
                'title' => '不能移动相同包裹内容',
                'body'  => '您无法在单次调拨中多次移动同一包裹内容，也无法将包裹拆分到两个库位之间。',
            ],
        ],
    ],
];
