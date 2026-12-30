<?php

return [
    'unknown'             => '未知',
    'other'               => '其他',
    'share'               => '分享',
    'status'              => '状态',
    'delivery-status'     => '出库状态',
    'billing'             => '开票',
    'stats'               => [
        'heading'            => '关键指标',
        'total-quotations'   => '报价单总数',
        'total-sales-orders' => '销售订单总数',
        'total-revenue'      => '总收入',
        'average-revenue'    => '平均收入',
        'increase'           => '增长',
        'decrease'           => '减少',
    ],

    'monthly-sales'       => [
        'heading' => '月度销售额',
        'revenue' => '收入',
    ],

    'revenue-by-category' => [
        'heading' => '按类别统计收入',
        'revenue' => '收入',
    ],

    'sales-persons'       => [
        'heading' => '销售人员业绩',
        'revenue' => '收入',
    ],

    'top-products'        => [
        'heading' => '热门产品',
        'columns' => [
            'name'     => '产品',
            'quantity' => '已售数量',
            'revenue'  => '收入',
        ],
    ],

    'top-customers'       => [
        'heading' => '热门客户',
        'columns' => [
            'name'    => '客户',
            'orders'  => '订单',
            'revenue' => '收入',
        ],
    ],

    'top-sales-orders'    => [
        'heading' => '热门销售订单',
        'columns' => [
            'reference'      => '订单编号',
            'customer'       => '客户',
            'amount'         => '总金额',
            'invoice-status' => '发票状态',
        ],
    ],

    'top-quotations'      => [
        'heading' => '热门报价单',
        'columns' => [
            'reference' => '编号',
            'customer'  => '客户',
            'amount'    => '金额',
        ],
    ],
];
