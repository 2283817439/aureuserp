<?php

return [
    'navigation' => [
        'settings' => [
            'label' => '设置',
            'group' => '采购',
        ],
    ],

    'documents' => [
        'purchase-order-title'  => '采购订单 #:name',
        'buyer'                 => '买家',
        'order-reference'       => '订单编号',
        'order-deadline'        => '订单截止日期',
        'expected-arrival'      => '预期到达',
        'description'           => '描述',
        'product'               => '产品',
        'quantity'              => '数量',
        'unit'                  => '单位',
        'unit-price'            => '单价',
        'discount'              => '折扣',
        'tax'                   => '税',
        'taxes'                 => '税',
        'amount'                => '金额',
        'untaxed-amount'        => '未含税金额',
        'total'                 => '合计',
        'quotation-valid-until' => '报价单有效期至：',
        'payment-terms'         => '付款条件：',
        'agreement-validity'    => '协议有效期',
        'contact'               => '联系人',
        'reference'             => '编号',
        'terms-and-conditions'  => '条款与条件：',
        'additional-terms'      => '附加条款：',
    ],

    'api' => [
        'purchase-order' => [
            'currency-locked'   => '采购订单确认后无法更改货币。',
            'order-date-locked' => '采购订单确认后无法更改订单截止日期。',
        ],
    ],
];
