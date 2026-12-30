<?php

return [
    'table' => [
        'columns' => [
            'reference'         => '编号',
            'total-amount'      => '总金额',
            'confirmation-date' => '确认日期',
            'status'            => '状态',
        ],
    ],

    'products' => [
        'columns' => [
            'product'    => '产品',
            'quantity'   => '数量',
            'unit-price' => '单价',
            'taxes'      => '税',
            'discount'   => '折扣 %',
            'amount'     => '金额',
        ],
    ],

    'infolist' => [
        'settings' => [
            'entries' => [
                'buyer' => '买家',
            ],

            'actions' => [
                'accept' => [
                    'label' => '接受',

                    'notification' => [
                        'title' => '报价单已接受',
                        'body'  => '询价单已成功确认。',
                    ],

                    'message' => [
                        'body' => '询价单已被供应商确认。',
                    ],
                ],

                'decline' => [
                    'label' => '拒绝',

                    'notification' => [
                        'title' => '报价单已拒绝',
                        'body'  => '询价单已成功拒绝。',
                    ],

                    'message' => [
                        'body' => '询价单已被供应商拒绝。',
                    ],
                ],

                'print' => [
                    'label' => '下载/打印',
                ],
            ],
        ],

        'general' => [
            'entries' => [
                'purchase-order'        => '采购订单 #:id',
                'quotation'             => '询价单 #:id',
                'order-date'            => '订单日期',
                'from'                  => '从',
                'confirmation-date'     => '确认日期',
                'receipt-date'          => '入库日期',
                'products'              => '产品',
                'untaxed-amount'        => '未含税金额',
                'tax-amount'            => '税额',
                'total'                 => '合计',
                'communication-history' => '沟通记录',
            ],
        ],
    ],
];
