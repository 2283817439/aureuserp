<?php

return [
    'title' => '报价单',

    'navigation' => [
        'title' => '报价单',
    ],

    'global-search' => [
        'customer'  => '客户',
        'reference' => '编号',
        'amount'    => '金额',
    ],

    'form' => [
        'section' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'customer'       => '客户',
                    'expiration'     => '到期',
                    'quotation-date' => '报价日期',
                    'order-date'     => '订单日期',
                    'payment-term'   => '付款条件',
                    'price-list'     => '价目表',
                ],
            ],
        ],

        'tabs' => [
            'order-line' => [
                'title' => '订单明细行',

                'repeater' => [
                    'products' => [
                        'title'       => '产品',
                        'add-product' => '添加产品',

                        'columns'     => [
                            'product'                    => '产品',
                            'product-variants'           => '产品变体',
                            'product-simple'             => '简单产品',
                            'quantity'                   => '数量',
                            'insufficient-stock-tooltip' => '库存不足，无法满足此需求。',
                            'uom'                        => '计量单位',
                            'lead-time'                  => '提前期',
                            'qty-delivered'              => '已交付',
                            'qty-invoiced'               => '已开票',
                            'packaging-qty'              => '包装数量',
                            'packaging'                  => '包装',
                            'unit-price'                 => '单价',
                            'cost'                       => '成本',
                            'margin'                     => '毛利',
                            'taxes'                      => '税',
                            'amount'                     => '金额',
                            'margin-percentage'          => '毛利率 (%)',
                            'discount-percentage'        => '折扣 (%)',
                        ],

                        'fields'      => [
                            'product'             => '产品',
                            'product-variants'    => '产品变体',
                            'product-simple'      => '简单产品',
                            'quantity'            => '数量',
                            'uom'                 => '计量单位',
                            'lead-time'           => '提前期',
                            'qty-delivered'       => '已交付数量',
                            'qty-invoiced'        => '已开票数量',
                            'packaging-qty'       => '包装数量',
                            'packaging'           => '包装',
                            'unit-price'          => '单价',
                            'cost'                => '成本',
                            'margin'              => '毛利',
                            'taxes'               => '税',
                            'amount'              => '金额',
                            'margin-percentage'   => '毛利率 (%)',
                            'discount-percentage' => '折扣 (%)',
                        ],

                        'notifications' => [
                            'quantity-below-delivered' => [
                                'title' => '无法减少数量',
                                'body'  => '您无法将数量减少到已交付数量（:qty）以下。',
                            ],
                        ],

                        'delete-action' => [
                            'error' => [
                                'title' => '无法删除产品',
                                'body'  => '无法从已确认的销售订单中删除产品。',
                            ],
                        ],

                        'actions' => [
                            'open-product' => [
                                'tooltip' => '打开产品',
                            ],
                        ],
                    ],

                    'product-optional' => [
                        'title'       => '可选产品',
                        'add-product' => '添加产品',

                        'columns' => [
                            'product'             => '产品',
                            'description'         => '描述',
                            'quantity'            => '数量',
                            'uom'                 => '计量单位',
                            'unit-price'          => '单价',
                            'discount-percentage' => '折扣 (%)',
                        ],

                        'fields'      => [
                            'product'             => '产品',
                            'description'         => '描述',
                            'quantity'            => '数量',
                            'uom'                 => '计量单位',
                            'unit-price'          => '单价',
                            'discount-percentage' => '折扣 (%)',

                            'actions' => [
                                'tooltip' => [
                                    'add-order-line' => '添加订单行',
                                    'already-added'  => '已添加到订单',
                                ],

                                'notifications' => [
                                    'product-added' => [
                                        'title' => '产品已添加',
                                        'body'  => '产品已成功添加。',
                                    ],

                                    'product-not-found' => [
                                        'title' => '未找到产品',
                                    ],

                                    'product-already-exists' => [
                                        'title' => '产品已存在',
                                        'body'  => '此产品已在订单行中。请改为更新现有行。',
                                    ],

                                    'missing-product-data' => [
                                        'title' => '缺少产品数据',
                                        'body'  => '无法处理所选产品。',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'other-information' => [
                'title' => '其他信息',

                'fieldset' => [
                    'sales' => [
                        'title' => '销售',

                        'fields' => [
                            'sales-person'       => '销售员',
                            'customer-reference' => '客户编号',
                            'tags'               => '标签',
                        ],
                    ],

                    'shipping' => [
                        'title'  => '配送',
                        'fields' => [
                            'warehouse'       => '仓库',
                            'commitment-date' => '出库日期',
                        ],
                    ],

                    'tracking' => [
                        'title'  => '追踪',
                        'fields' => [
                            'source-document' => '源单据',
                            'medium'          => '媒介',
                            'source'          => '来源',
                            'campaign'        => '营销活动',
                        ],
                    ],

                    'additional-information' => [
                        'title' => '附加信息',

                        'fields' => [
                            'company'    => '公司',
                            'currency'   => '货币',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'number'             => '编号',
            'status'             => '状态',
            'delivery-status'    => '出库状态',
            'invoice-status'     => '发票状态',
            'creation-date'      => '创建日期',
            'commitment-date'    => '承诺日期',
            'expected-date'      => '预期日期',
            'customer'           => '客户',
            'sales-person'       => '销售员',
            'sales-team'         => '销售团队',
            'untaxed-amount'     => '未含税金额',
            'amount-tax'         => '税额',
            'amount-total'       => '总金额',
            'customer-reference' => '客户编号',
        ],

        'summarizers' => [
            'total'        => '合计',
            'taxes'        => '税',
            'total-amount' => '总金额',
        ],

        'filters' => [
            'sales-person'     => '销售员',
            'utm-source'       => 'UTM 来源',
            'company'          => '公司',
            'customer'         => '客户',
            'journal'          => '日记账',
            'invoice-address'  => '发票地址',
            'shipping-address' => '收货地址',
            'fiscal-position'  => '财政状况',
            'payment-term'     => '付款条件',
            'currency'         => '货币',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
        ],

        'groups' => [
            'medium'          => '媒介',
            'source'          => '来源',
            'team'            => '团队',
            'sales-person'    => '销售员',
            'currency'        => '货币',
            'company'         => '公司',
            'customer'        => '客户',
            'quotation-date'  => '报价日期',
            'commitment-date' => '承诺日期',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '报价单已恢复',
                    'body'  => '报价单已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '报价单已删除',
                    'body'  => '报价单已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '报价单已永久删除',
                    'body'  => '报价单已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '报价单已恢复',
                    'body'  => '这些报价单已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '报价单已删除',
                    'body'  => '这些报价单已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '报价单已永久删除',
                    'body'  => '这些报价单已成功强制删除。',
                ],
            ],
        ],

        'empty-state-action' => [
            'create' => [
                'notification' => [
                    'title' => '报价单已创建',
                    'body'  => '这些报价单已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'section' => [
            'general' => [
                'title'   => '通用',
                'entries' => [
                    'sale-order'     => '销售订单',
                    'customer'       => '客户',
                    'expiration'     => '到期',
                    'quotation-date' => '报价日期',
                    'payment-term'   => '付款条件',
                ],
            ],
        ],

        'tabs' => [
            'order-line' => [
                'title' => '订单明细行',

                'repeater' => [
                    'products' => [
                        'title'       => '产品',
                        'add-product' => '添加产品',
                        'entries'     => [
                            'product'             => '产品',
                            'product-variants'    => '产品变体',
                            'product-simple'      => '简单产品',
                            'quantity'            => '数量',
                            'qty-delivered'       => '已交付',
                            'qty-invoiced'        => '已开票',
                            'uom'                 => '计量单位',
                            'lead-time'           => '提前期',
                            'packaging-qty'       => '包装数量',
                            'packaging'           => '包装',
                            'unit-price'          => '单价',
                            'cost'                => '成本',
                            'margin'              => '毛利',
                            'taxes'               => '税',
                            'amount'              => '金额',
                            'margin-percentage'   => '毛利率 (%)',
                            'discount-percentage' => '折扣 (%)',
                            'sub-total'           => '小计',
                        ],
                    ],

                    'product-optional' => [
                        'title'       => '可选产品',
                        'add-product' => '添加产品',
                        'entries'     => [
                            'product'             => '产品',
                            'description'         => '描述',
                            'quantity'            => '数量',
                            'uom'                 => '计量单位',
                            'unit-price'          => '单价',
                            'discount-percentage' => '折扣 (%)',
                            'sub-total'           => '小计',

                            'actions' => [
                                'tooltip' => [
                                    'add-order-line' => '添加订单行',
                                ],

                                'notifications' => [
                                    'product-added' => [
                                        'title' => '产品已添加',
                                        'body'  => '产品已成功添加。',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'other-information' => [
                'title' => '其他信息',

                'fieldset' => [
                    'sales' => [
                        'title' => '销售',

                        'entries' => [
                            'sales-person'       => '销售员',
                            'customer-reference' => '客户编号',
                            'tags'               => '标签',
                        ],
                    ],

                    'shipping' => [
                        'title'   => '配送',
                        'entries' => [
                            'commitment-date' => '出库日期',
                        ],
                    ],

                    'tracking' => [
                        'title'   => '追踪',
                        'entries' => [
                            'source-document' => '源单据',
                            'medium'          => '媒介',
                            'source'          => '来源',
                            'campaign'        => '营销活动',
                        ],
                    ],

                    'additional-information' => [
                        'title' => '附加信息',

                        'entries' => [
                            'company'  => '公司',
                            'currency' => '货币',
                        ],
                    ],
                ],
            ],

            'term-and-conditions' => [
                'title' => '条款与条件',
            ],
        ],
    ],
];
