<?php

return [
    'title' => '付款',

    'navigation' => [
        'title' => '付款',
        'group' => '发票',
    ],

    'global-search' => [
        'partner' => '合作伙伴',
        'amount'  => '金额',
        'date'    => '日期',
    ],

    'form' => [
        'sections' => [
            'fields' => [
                'payment-type'          => '付款类型',
                'memo'                  => '备忘',
                'date'                  => '日期',
                'amount'                => '金额',
                'currency'              => '货币',
                'payment-method'        => '付款方式',
                'customer'              => '客户',
                'vendor'                => '供应商',
                'journal'               => '日记账',
                'customer-bank-account' => '客户银行账户',
                'vendor-bank-account'   => '供应商银行账户',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'            => '名称',
            'date'            => '日期',
            'journal'         => '日记账',
            'payment-method'  => '付款方式',
            'partner'         => '合作伙伴',
            'amount-currency' => '金额（货币）',
            'amount'          => '金额',
            'state'           => '状态',
            'company'         => '公司',
            'currency'        => '货币',
            'created-by'      => '创建人',
        ],

        'groups' => [
            'name'                             => '名称',
            'company'                          => '公司',
            'journal'                          => '日记账',
            'partner'                          => '合作伙伴',
            'payment-method-line'              => '付款方式行',
            'payment-method'                   => '付款方式',
            'partner-bank-account'             => '合作伙伴银行账户',
            'created-at'                       => '创建时间',
            'updated-at'                       => '更新时间',
        ],

        'filters' => [
            'company'                          => '公司',
            'journal'                          => '日记账',
            'customer-bank-account'            => '客户银行账户',
            'payment-method'                   => '付款方式',
            'currency'                         => '货币',
            'partner'                          => '合作伙伴',
            'payment-method-line'              => '付款方式行',
            'created-at'                       => '创建时间',
            'updated-at'                       => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '付款已删除',
                    'body'  => '付款已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '付款已删除',
                    'body'  => '付款已成功删除。',
                ],
            ],
        ],

        'toolbar-actions' => [
            'export' => [
                'label' => '导出',
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'payment-information' => [
                'title'   => '付款信息',
                'entries' => [
                    'state'                 => '状态',
                    'vendor'                => '供应商',
                    'customer'              => '客户',
                    'payment-type'          => '付款类型',
                    'journal'               => '日记账',
                    'customer-bank-account' => '客户银行账户',
                    'vendor-bank-account'   => '供应商银行账户',
                    'amount'                => '金额',
                    'payment-method'        => '付款方式',
                    'date'                  => '日期',
                    'memo'                  => '备忘',
                ],
            ],
        ],
    ],

];
