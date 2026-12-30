<?php

return [
    'navigation' => [
        'title' => '收银台',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'             => '收银台',
                    'name-placeholder' => '例如 NYC Shop',
                    'code'             => '短代码',
                    'code-helper-text' => '用作订单和会话编号的前缀。',
                    'is-active'        => '启用',
                ],
            ],

            'configurations' => [
                'title' => '配置',

                'tabs' => [
                    'restaurant' => [
                        'title' => '餐厅模式',

                        'fields' => [
                            'is-restaurant'                 => '是酒吧/餐厅',
                            'is-restaurant-helper-text'     => '启用餐桌管理、拆分账单和备餐单。',
                            'enable-split-bill'             => '允许拆分账单',
                            'enable-split-bill-helper-text' => '拆分合计或订单行。',
                            'enable-print-bill'             => '提前打印收据',
                            'enable-print-bill-helper-text' => '允许在付款前打印收据。',
                            'enable-takeaway'               => '堂食 / 外带',
                            'enable-takeaway-helper-text'   => '根据客户堂食还是外带调整税率。',
                            'takeaway-fiscal-position'      => '备选财税位置',
                            'floors'                        => '楼层与餐桌地图',
                            'floors-helper-text'            => '设计楼层并将订单分配到餐桌。',
                        ],
                    ],

                    'payment' => [
                        'title' => '付款',

                        'fields' => [
                            'payment-methods'                        => '付款方式',
                            'enable-maximum-difference'              => '设置最大差异',
                            'enable-maximum-difference-helper-text'  => '设置会话关闭时预期金额与盘点金额之间允许的最大差异。',
                            'amount-authorized-diff'                 => '最大差异',
                            'enable-cash-rounding'                   => '现金舍入',
                            'enable-cash-rounding-helper-text'       => '定义现金支付所用货币的最小币值。',
                            'cash-rounding'                          => '舍入方式',
                            'enable-only-round-cash-method'          => '仅对现金应用舍入',
                            'enable-tip'                             => '小费',
                            'enable-tip-helper-text'                 => '接受客户小费，或将其找零转为小费。',
                            'tip-product'                            => '小费产品',
                        ],
                    ],

                    'interface' => [
                        'title' => '收银台界面',

                        'fields' => [
                            'enable-customer-required'              => '必须选择客户',
                            'show-product-images'                   => '显示产品图片',
                            'show-category-images'                  => '显示类别图片',
                            'limited-products-amount'               => '已加载产品',
                            'limited-products-amount-helper-text'   => '会话打开时加载到终端的产品数量。',
                        ],
                    ],

                    'products' => [
                        'title' => '产品与收银台类别',

                        'fields' => [
                            'show-margins-and-costs'             => '显示毛利与成本',
                            'show-margins-and-costs-helper-text' => '在产品信息上显示毛利与成本。',
                            'limit-categories'                   => '限制类别',
                            'limit-categories-helper-text'       => '选择可用的产品收银台类别。',
                            'locked-by-session'                  => '会话打开时锁定',
                            'categories'                         => '可用的收银台产品分类',
                        ],
                    ],

                    'accounting' => [
                        'title' => '会计',

                        'fields' => [
                            'journal'                                  => '订单日记账',
                            'journal-helper-text'                      => '用于会话结账分录的日记账。',
                            'invoice-journal'                          => '发票日记账',
                            'is-closing-entry-by-product'              => '按产品的关账凭证',
                            'is-closing-entry-by-product-helper-text'  => '在自动生成的关账凭证中显示销售行按产品划分的明细。',
                            'enable-fiscal-position'                   => '灵活税率',
                            'enable-fiscal-position-helper-text'       => '使用财务状况按订单获取不同税率。',
                            'fiscal-position'                          => '默认财税位置',
                            'fiscal-positions'                         => '税务立场',
                            'receivable-account'                       => '中间科目',
                            'receivable-account-helper-text'           => '留空以使用收银台设置中的默认应收账户。',
                            'cash-movement-account'                    => '现金存入/取出科目',
                            'balancing-account'                        => '平衡科目',
                            'enable-cogs'                              => '销售成本',
                            'enable-cogs-helper-text'                  => '在会话关闭时过账已售产品的成本。',
                            'cogs-journal'                             => '销货成本日记账',
                            'stock-output-account'                     => '库存出库账户',
                        ],
                    ],

                    'pricing' => [
                        'title' => '定价',

                        'fields' => [
                            'tax-display'                            => '产品价格',
                            'tax-display-helper-text'                => '终端和收据上显示的产品价格。',
                            'enable-price-control'                   => '价格控制',
                            'enable-price-control-helper-text'       => '将价格修改限制为经理。',
                            'enable-price-list'                      => '灵活价目表',
                            'enable-price-list-helper-text'          => '为每个产品设置多个价格、自动折扣等。',
                            'price-list'                             => '默认价格表',
                            'price-list-helper-text'                 => '适用于本收银机上的全部订单。仅当灵活价格表开启时，收银员才能切换价格表。',
                            'price-lists'                            => '可用价格表',
                            'enable-line-discount'                   => '行折扣',
                            'enable-line-discount-helper-text'       => '允许收银员按行设置折扣。',
                            'enable-global-discount'                 => '全局折扣',
                            'enable-global-discount-helper-text'     => '添加一个用于设置全局折扣的按钮。',
                            'discount-product'                       => '折扣产品',
                            'global-discount-percentage'             => '折扣 %',
                            'global-discount-percentage-helper-text' => '收银员应用全局折扣时默认提供的百分比。',
                        ],
                    ],

                    'receipts' => [
                        'title' => '供应商账单与收据',

                        'fields' => [
                            'enable-receipt-print'                   => '收据打印',
                            'enable-receipt-print-helper-text'       => '付款后在收据界面显示打印按钮。',
                            'enable-receipt-auto-print'              => '自动打印收据',
                            'enable-receipt-auto-print-helper-text'  => '付款登记后自动打印收据。',
                            'receipt-header'                         => '收据页眉',
                            'receipt-footer'                         => '收据页脚',
                            'bills'                                  => '硬币/纸币',
                            'bills-helper-text'                      => '开场与关账盘点现金时提供的面额。',
                        ],
                    ],

                    'preparation' => [
                        'title' => '准备',

                        'fields' => [
                            'printers'             => '备餐打印机',
                            'printers-helper-text' => '在厨房、吧台等处打印订单。',
                        ],
                    ],

                    'inventory' => [
                        'title' => '库存',

                        'fields' => [
                            'operation-type'                => '作业类型',
                            'operation-type-helper-text'    => '用于记录产品拣货。产品从其默认源库位消耗。',
                            'return-operation-type'         => '退货工序类型',
                            'warehouse'                     => '仓库',
                            'enable-ship-later'             => '允许稍后发货',
                            'enable-ship-later-helper-text' => '销售产品并稍后交付。',
                            'ship-later-route'              => '特定路线',
                            'picking-policy'                => '发货政策',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'           => '收银台',
                    'code'           => '短代码',
                    'company-name'   => '公司',
                    'warehouse-name' => '仓库',
                    'journal-name'   => '订单日记账',
                    'is-restaurant'  => '是酒吧/餐厅',
                    'is-active'      => '启用',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'           => '名称',
            'closing'        => '关闭中',
            'balance'        => '余额',
            'code'           => '代码',
            'warehouse'      => '仓库',
            'operation-type' => '作业类型',
            'journal'        => '销售日记账',
            'is-restaurant'  => '餐厅',
            'is-active'      => '启用',
            'company'        => '公司',
        ],

        'groups' => [
            'warehouse' => '仓库',
            'company'   => '公司',
        ],

        'record-actions' => [
            'restore' => [
                'notification' => [
                    'success' => [
                        'title' => '收银台已恢复',
                        'body'  => '收银台已恢复。',
                    ],
                ],
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '收银台已删除',
                        'body'  => '收银台已删除。',
                    ],
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '收银台已永久删除',
                        'body'  => '收银台已永久删除。',
                    ],

                    'error' => [
                        'title' => '收银台无法删除',
                        'body'  => '该收银台已有会话或订单，无法永久删除。请改为将其归档。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '收银台已永久删除',
                        'body'  => '所选收银台已永久删除。',
                    ],

                    'error' => [
                        'title' => '收银台无法删除',
                        'body'  => '一个或多个收银台因已有会话或订单而无法永久删除。请改为归档。',
                    ],
                ],
            ],
        ],
    ],
];
