<?php

return [
    'title' => '报价单模板',

    'navigation' => [
        'title'  => '报价单模板',
        'group'  => '销售订单',
    ],

    'form' => [
        'tabs' => [
            'products' => [
                'title'  => '产品',
                'fields' => [
                    'products'     => '产品',
                    'name'         => '名称',
                    'quantity'     => '数量',
                ],
            ],

            'terms-and-conditions' => [
                'title'  => '条款与条件',
                'fields' => [
                    'note-placeholder' => '在此编写报价单的条款和条件。',
                ],
            ],
        ],

        'sections' => [
            'general' => [
                'title' => '通用信息',

                'fields' => [
                    'name'               => '名称',
                    'quotation-validity' => '报价单有效期',
                    'sale-journal'       => '销售日记账',
                ],
            ],

            'signature-and-payment' => [
                'title' => '签名与付款',

                'fields' => [
                    'online-signature'      => '在线签名',
                    'online-payment'        => '在线付款',
                    'prepayment-percentage' => '预付款百分比',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'created-by'            => '创建人',
            'company'               => '公司',
            'name'                  => '名称',
            'number-of-days'        => '天数',
            'journal'               => '销售日记账',
            'signature-required'    => '需要签名',
            'payment-required'      => '需要付款',
            'prepayment-percentage' => '预付款百分比',
        ],
        'groups'  => [
            'company' => '公司',
            'name'    => '名称',
            'journal' => '日记账',
        ],
        'filters' => [
            'created-by' => '创建人',
            'company'    => '公司',
            'name'       => '名称',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],
        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '报价单模板已删除',
                    'body'  => '报价单模板已成功删除。',
                ],
            ],

        ],
        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '报价单模板已删除',
                    'body'  => '报价单模板已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'tabs' => [
            'products' => [
                'title' => '产品',
            ],
            'terms-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
        'sections' => [
            'general' => [
                'title' => '通用信息',
            ],
            'signature_and_payment' => [
                'title' => '签名与付款',
            ],
        ],
        'entries' => [
            'product'               => '产品',
            'description'           => '描述',
            'quantity'              => '数量',
            'unit-price'            => '单价',
            'section-name'          => '分区名称',
            'note-title'            => '备注标题',
            'name'                  => '模板名称',
            'quotation-validity'    => '报价单有效期',
            'sale-journal'          => '销售日记账',
            'online-signature'      => '在线签名',
            'online-payment'        => '在线付款',
            'prepayment-percentage' => '预付款百分比',
        ],
    ],
];
