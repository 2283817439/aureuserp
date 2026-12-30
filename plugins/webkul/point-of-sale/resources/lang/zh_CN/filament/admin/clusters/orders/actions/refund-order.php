<?php

return [
    'label'          => '退回产品',
    'refunded-label' => '已退款',

    'form' => [
        'fields' => [
            'payment-method' => '退款付款方式',
            'lines'          => '待退款行',
            'selected'       => '退款',
            'product'        => '产品',
            'refundable'     => '可退款',
            'quantity'       => '数量',
        ],
    ],

    'notification' => [
        'success' => [
            'title' => '退款已创建',
            'body'  => '已为所选明细行创建退款订单。',
        ],
    ],
];
