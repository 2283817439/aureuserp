<?php

return [
    'form' => [
        'sections' => [
            'fields' => [
                'payment-term'         => '付款条件',
                'company'              => '公司',
                'company-placeholder'  => '全部公司',
                'early-discount'       => '提前付款折扣',
                'discount-days-prefix' => '如在以下期限内付款',
                'discount-days-suffix' => '天',
                'reduced-tax'          => '减免税额',
                'note'                 => '备注',
                'status'               => '状态',
            ],
        ],

        'tabs' => [
            'due-terms' => [
                'title' => '到期条款',

                'repeater' => [
                    'due-terms' => [
                        'fields' => [
                            'value'                  => '值',
                            'due'                    => '到期',
                            'delay-type'             => '延迟类型',
                            'days-on-the-next-month' => '下月天数',
                            'days'                   => '天',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'payment-term' => '付款条件',
            'company'      => '公司',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'company-name'        => '公司名称',
            'discount-days'       => '折扣天数',
            'early-pay-discount'  => '提前付款折扣',
            'payment-term'        => '付款条件',
            'display-on-invoice'  => '在发票上显示',
            'early-discount'      => '提前付款折扣',
            'discount-percentage' => '折扣百分比',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '付款条件已恢复',
                    'body'  => '付款条款已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '付款条件已删除',
                    'body'  => '付款条件已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '付款条件已永久删除',
                        'body'  => '付款条款已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '付款条件永久删除失败',
                        'body'  => '该付款条款有关联的记账凭证，无法强制删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '付款条件已恢复',
                    'body'  => '这些付款条款已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '付款条件已删除',
                    'body'  => '这些付款条款已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '付款条件已永久删除',
                        'body'  => '这些付款条款已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '付款条件永久删除失败',
                        'body'  => '这些付款条款有关联的记账凭证，无法强制删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'payment-term'         => '付款条件',
                'early-discount'       => '提前付款折扣',
                'discount-percentage'  => '折扣百分比',
                'discount-days-prefix' => '如在以下期限内付款',
                'discount-days-suffix' => '天',
                'reduced-tax'          => '减免税额',
                'note'                 => '备注',
                'status'               => '状态',
            ],
        ],

        'tabs' => [
            'due-terms' => [
                'title' => '到期条款',

                'repeater' => [
                    'due-terms' => [
                        'entries' => [
                            'value'                  => '值',
                            'due'                    => '到期',
                            'delay-type'             => '延迟类型',
                            'days-on-the-next-month' => '下月天数',
                            'days'                   => '天',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
