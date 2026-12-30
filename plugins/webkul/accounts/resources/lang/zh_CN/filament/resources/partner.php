<?php

return [
    'title' => '合作伙伴',

    'navigation' => [
        'title' => '合作伙伴',
    ],

    'form' => [
        'tabs' => [
            'sales-purchases' => [
                'fieldsets' => [
                    'sales' => [
                        'title' => '销售',

                        'fields' => [
                            'sales-person'   => '销售员',
                            'payment-terms'  => '付款条件',
                            'payment-method' => '付款方式',
                        ],
                    ],

                    'purchase' => [
                        'title' => '采购',

                        'fields' => [
                            'payment-terms'  => '付款条件',
                            'payment-method' => '付款方式',
                        ],
                    ],

                    'fiscal-information' => [
                        'title' => '税务信息',

                        'fields' => [
                            'fiscal-position'    => '财政状况',
                        ],
                    ],
                ],
            ],

            'invoicing' => [
                'title'  => '开票',

                'fieldsets' => [
                    'customer-invoices' => [
                        'title' => '客户发票',

                        'fields' => [
                            'invoice-sending-method'   => '发票发送方式',
                            'invoice-edi-format-store' => '电子发票格式',
                            'peppol-eas'               => 'Peppol 地址',
                            'endpoint'                 => '端点',
                        ],
                    ],

                    'accounting-entries' => [
                        'title' => '会计分录',

                        'fields' => [
                            'account-receivable' => '应收账款',
                            'account-payable'    => '应付账款',
                        ],
                    ],

                    'automation' => [
                        'title' => '自动化',

                        'fields' => [
                            'auto-post-bills'                => '自动过账供应商账单',
                            'ignore-abnormal-invoice-amount' => '忽略异常发票金额',
                            'ignore-abnormal-invoice-date'   => '忽略异常发票日期',
                        ],
                    ],
                ],
            ],

            'internal-notes' => [
                'title' => '内部备注',
            ],
        ],
    ],

    'infolist' => [

        'tabs' => [
            'sales-purchases' => [
                'fieldsets' => [
                    'sales' => [
                        'title' => '销售',

                        'entries' => [
                            'sales-person'   => '销售员',
                            'payment-terms'  => '付款条件',
                            'payment-method' => '付款方式',
                        ],
                    ],

                    'purchase' => [
                        'title' => '采购',

                        'entries' => [
                            'payment-terms'  => '付款条件',
                            'payment-method' => '付款方式',
                        ],
                    ],

                    'fiscal-information' => [
                        'title' => '税务信息',

                        'entries' => [
                            'fiscal-position'    => '财政状况',
                        ],
                    ],
                ],
            ],

            'invoicing' => [
                'title'  => '开票',

                'fieldsets' => [
                    'customer-invoices' => [
                        'title' => '客户发票',

                        'entries' => [
                            'invoice-sending-method'   => '发票发送方式',
                            'invoice-edi-format-store' => '电子发票格式',
                            'peppol-eas'               => 'Peppol 地址',
                            'endpoint'                 => '端点',
                        ],
                    ],

                    'accounting-entries' => [
                        'title' => '会计分录',

                        'entries' => [
                            'account-receivable' => '应收账款',
                            'account-payable'    => '应付账款',
                        ],
                    ],

                    'automation' => [
                        'title' => '自动化',

                        'entries' => [
                            'auto-post-bills'                => '自动过账供应商账单',
                            'ignore-abnormal-invoice-amount' => '忽略异常发票金额',
                            'ignore-abnormal-invoice-date'   => '忽略异常发票日期',
                        ],
                    ],
                ],
            ],

            'internal-notes' => [
                'title' => '内部备注',
            ],
        ],
    ],
];
