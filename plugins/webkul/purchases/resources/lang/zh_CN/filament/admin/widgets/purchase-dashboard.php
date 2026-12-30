<?php

return [
    'unknown'       => '未知',
    'other'         => '其他',
    'share'         => '分享',
    'status'        => '状态',
    'receipt-status'=> '入库单状态',
    'stats'         => [
        'heading'              => '关键指标',
        'draft-rfqs'           => '询价单草稿',
        'sent-rfqs'            => '已发送的询价单',
        'confirmed-orders'     => '已确认订单',
        'total-purchase-value' => '采购价值合计',
        'increase'             => '增长 :percent%',
        'decrease'             => '下降 :percent%',
        'no-change'            => '无变更',
    ],

    'trend'        => [
        'heading' => '按状态查看采购订单趋势',
        'states'  => [
            'draft'    => '草稿',
            'sent'     => '已发送',
            'purchase' => '采购',
            'done'     => '已完成',
            'canceled' => '已取消',
        ],
    ],

    'vendor-spend' => [
        'heading'         => '供应商支出占比',
        'total-purchased' => '已采购合计',
    ],

    'top-orders'   => [
        'heading' => '热门订单',
        'columns' => [
            'reference'      => '订单编号',
            'vendor'         => '供应商',
            'billing-status' => '开票状态',
            'amount'         => '总金额',
        ],
    ],

    'top-products' => [
        'heading' => '热门采购产品',
        'columns' => [
            'name'     => '产品',
            'quantity' => '数量合计',
            'value'    => '价值合计',
        ],
    ],
    'top-rfqs'     => [
        'heading' => '热门询价单',
        'columns' => [
            'reference' => '询价单编号',
            'status'    => '状态',
            'amount'    => '总金额',
        ],
    ],

    'top-vendors'  => [
        'heading' => '热门供应商',
        'columns' => [
            'vendor' => '供应商',
            'orders' => '订单',
            'amount' => '支出合计',
        ],
    ],
];
