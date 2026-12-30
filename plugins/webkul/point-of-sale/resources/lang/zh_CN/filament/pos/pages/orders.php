<?php

return [
    'title' => '订单',

    'navigation' => [
        'label' => '订单',
    ],

    'walk-in' => '散客',

    'search' => '按订单、收据或客户搜索',

    'search-restaurant' => '按订单、收据、客户或桌号搜索',

    'select-order' => '选择订单以查看其明细行。',

    'line-discount' => '−:discount% 折扣',

    'taxes' => '税',

    'total' => '合计',

    'status' => [
        'active' => '全部进行中的订单',
    ],

    'columns' => [
        'date'     => '日期',
        'receipt'  => '入库单号',
        'order'    => '订单号',
        'customer' => '客户',
        'cashier'  => '收银员',
        'tracking' => '跟踪编号',
        'table'    => '表格',
        'total'    => '合计',
        'status'   => '状态',
    ],

    'refund' => [
        'prompt'    => '选择要退款的产品并设置数量',
        'refunded'  => '已退款：',
        'to-refund' => '待退款：',
        'qty'       => '数量',
        'price'     => '价格',
        'backspace' => '退格',

        'max-exceeded' => [
            'title' => '已超过最大值',
            'body'  => '请求退款的数量高于订购数量。请求退款 :requested，但最多只能退款 :max。',
        ],
    ],

    'actions' => [
        'print'    => '打印收据',
        'back'     => '返回',
        'details'  => '详情',
        'refund'   => '退款',
        'previous' => '上一页',
        'next'     => '下一页',

        'refund-notification' => [
            'title' => '退款已创建',
            'body'  => '退款 :order 已可结算。',
        ],

        'cancel' => [
            'label'       => '取消',
            'heading'     => '取消此订单？',
            'description' => '该订单已在未付款的情况下关闭，不再阻止关闭收银机。此操作无法撤销。',

            'notification' => [
                'title' => '订单已取消',
                'body'  => ':order 已取消。',
            ],
        ],

        'invoice' => [
            'label'   => '发票',
            'heading' => '为此订单创建发票？',

            'notification' => [
                'title' => '发票已创建',
            ],
        ],
    ],

    'empty' => [
        'heading'     => '尚无订单',
        'description' => '未结会话期间接下的订单将显示在此处。',
    ],
];
