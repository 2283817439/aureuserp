<?php

return [
    'unknown'           => '未知',
    'other'             => '其他',
    'payment-state'     => '付款状态',
    'customer'          => '客户',
    'vendor'            => '供应商',
    'increase'          => '增长 :percent%',
    'decrease'          => '下降 :percent%',
    'no-change'         => '无变更',
    'invoice-stats'     => [
        'heading' => '发票',
        'total'   => '已开票合计',
        'count'   => '发票数量',
        'paid'    => '已付发票',
        'unpaid'  => '未付发票',
    ],

    'bill-stats'        => [
        'heading' => '供应商账单',
        'total'   => '已开票合计',
        'count'   => '供应商账单数量',
        'paid'    => '已付供应商账单',
        'unpaid'  => '未付供应商账单',
    ],

    'revenue-over-time' => [
        'heading'     => '随时间确认收入',
        'description' => '每日已付客户发票',
        'revenue'     => '收入',
    ],

    'invoice-status'    => [
        'heading'     => '按状态统计的发票',
        'description' => '按付款状态统计的开票金额',
    ],

    'customer-revenue'  => [
        'heading'      => '客户收入分成',
        'total-billed' => '已开票合计',
        'center-label' => '合计',
    ],

    'salespersons'      => [
        'heading'      => '销售人员业绩',
        'total-billed' => '已开票合计',
    ],

    'top-invoices'      => [
        'heading' => '热门发票',
        'columns' => [
            'reference' => '编号',
            'date'      => '发票日期',
            'amount'    => '合计',
        ],
    ],

    'top-bills'         => [
        'heading' => '热门供应商账单',
        'columns' => [
            'reference' => '供应商账单编号',
            'date'      => '供应商账单日期',
            'amount'    => '合计',
        ],
    ],
];
