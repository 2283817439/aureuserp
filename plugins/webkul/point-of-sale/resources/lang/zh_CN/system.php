<?php

return [
    'unexpected-error' => '服务器出错。请重试，如问题持续，请咨询经理。',

    'products' => [
        'tip'      => '小费',
        'discount' => '折扣',
    ],

    'picking' => [
        'operation-type-missing' => '订单 :order 未配置库存作业类型，因此未移动任何库存。',
    ],

    'config' => [
        'terminal-journal' => '收银台',
    ],

    'order-workflow' => [
        'customer' => [
            'required-by-terminal'       => '此收银台要求每个订单都有客户。',
            'required-to-invoice'        => '为此订单开票前请先选择客户。',
            'required-to-ship'           => '在稍后发货此订单前，请先选择客户。',
            'shipping-address-required'  => '所选客户需要配送地址，才能稍后发送此订单。',
            'required-by-payment-method' => '所选付款方式需要客户。',
        ],

        'mark-paid' => [
            'already-settled'          => '订单 :order 已结算。',
            'insufficient-payment'     => '订单 :order 未全额付款。',
            'cash-method-required'     => '订单 :order 无法超额付款，因为此终端未配置现金付款方式。',
        ],

        'cancel' => [
            'not-draft' => '订单 :order 已无法取消。',
        ],

        'split' => [
            'not-draft' => '订单 :order 已无法拆分。',
        ],

        'tip' => [
            'not-enabled' => '请先启用小费，并在收银台上设置小费产品。',
        ],

        'refund' => [
            'not-refundable'    => '订单 :order 无法退款。',
            'exceeds-sold'      => '退款数量超过 :product 的已售数量。',
            'no-payment-method' => '终端 :order 没有可用于退款的支付方式。',
            'nothing-to-refund' => '请至少选择一行进行退款。',
        ],
    ],

    'global-discount' => [
        'not-enabled' => '请先启用全局折扣，并在收银台上设置折扣产品。',
        'not-draft'   => '订单 :order 已无法打折。',
    ],

    'terminal-product-creator' => [
        'name-required'    => '为产品命名。',
        'defaults-missing' => '在收银台创建产品前，请先设置计量单位和产品类别。',
    ],

    'payment-method' => [
        'in-open-session' => '删除此付款方式前，请先关闭未结场次 :sessions。',
    ],

    'payment-method-provisioner' => [
        'cash'         => '现金',
        'cash-journal' => '现金',
    ],

    'order-sync' => [
        'product-missing'         => '此订单上的某种产品已不存在。请将其移除后重试。',
        'customer-missing'        => '此订单的客户已不存在。请选择其他客户。',
        'table-missing'           => '此订单的餐桌已不存在。请将订单移到另一张餐桌。',
        'price-list-missing'      => '此订单的价格表已不存在。',
        'fiscal-position-missing' => '此订单的财政状况已不存在。',
        'payment-method-missing'  => '此订单上的某种付款方式已不存在。',
        'refunded-order-missing'  => '要退款的订单已找不到。',
        'customer-email-invalid'  => '客户邮箱地址无效。',
        'discount-invalid'        => '行折扣必须在 0 到 100% 之间。',
    ],

    'order-processor' => [
        'price-locked'           => ':product 的价格变更需要经理批准。',
        'line-discount-disabled' => '此收银台已关闭行折扣。',
        'foreign-order'          => '此订单属于另一台收银机，无法在此更改。',
        'foreign-line'           => '本订单中的某件商品属于另一订单。请重新加载收银台后重试。',
    ],

    'floor-plan' => [
        'tables-in-use' => '餐桌 :tables 仍有未结订单。请先付款、释放或转移。',
    ],

    'session-preflight' => [
        'draft-orders' => '关闭会话前请支付或取消这些订单：:orders。',

        'journal' => [
            'missing'      => '在收银台上设置销售日记账。',
            'invalid-type' => '收银台日记账必须是销售日记账。',
        ],

        'invoice-journal' => [
            'missing'      => '为收银台设置发票日记账。',
            'invalid-type' => '发票日记账必须是销售日记账。',
        ],

        'receivable-account' => [
            'missing'          => '在收银台上设置应收账户。',
            'invalid-type'     => '收银台应收账款科目必须是应收账款科目。',
            'not-reconcilable' => '收银台应收账款科目必须允许对账。',
            'deprecated'       => '收银台应收账款科目已弃用。',
        ],

        'payment-methods' => [
            'missing'               => '为收银台至少添加一种付款方式。',
            'pay-later-unsupported' => '付款方式 :method 没有日记账，且尚不支持客户账户。',
            'journal-missing'       => '为支付方式 :method 设置日记账。',
            'journal-company'       => ':method 的日记账属于另一家公司。',
            'receivable-missing'    => '为 :method 设置应收账户。',
        ],

        'cash-journal' => [
            'multiple'             => '每个收银台仅支持一种现金付款方式。',
            'profit-loss-missing'  => '为现金日记账 :journal 设置损益账户。',
        ],

        'taxes' => [
            'account-missing' => ':tax 税有一行分配明细未设置账户。',
        ],

        'global-discount' => [
            'product-missing' => '在收银台上设置折扣产品以使用全局折扣。',
        ],

        'cogs' => [
            'stock-output-missing' => '启用销货成本前请设置库存出库账户。',
        ],
    ],

    'invoice-payer' => [
        'entry-reference' => '使用 :method 支付 :order 的发票（:invoice）',
    ],

    'session-closer' => [
        'entry-reference'                 => '收银台会话 :session',
        'payment-difference-reference'    => ':session 中 :method 的差异',
        'bank-payment-memo'               => '来自 :session 的 :method 付款',
        'cogs-reference'                  => ':session 的销货成本',
        'sales-line'                      => '收银台销售',
        'tax-line'                        => '收银台税额',
        'receivable-line'                 => '收银台应收款',
        'invoice-receivable-line'         => '收银台发票应收款',
        'cash-line'                       => '收银台现金',
        'cash-difference-line'            => '关账时现金差异',
        'cogs-line'                       => '销货成本',
        'stock-output-line'               => '库存出库',
        'balancing-line'                  => '关账差异',
        'rounding-line'                   => '现金舍入',
        'unbalanced'                      => '结账分录差额为 :delta。请选择平衡账户过账。',
        'income-account-missing'          => '未解析到 :product 的收入科目。',
        'expense-account-missing'         => '未解析到 :product 的费用科目。',
        'cash-account-missing'            => '现金日记账没有默认账户。',
        'cash-difference-account-missing' => '现金日记账没有损益账户。',
        'stock-output-missing'            => '在收银台上设置库存出库账户。',
        'line-account-missing'            => '结账凭证行没有科目。',
        'rounding-account-missing'        => '现金取整没有损益账户。',
        'difference-exceeded'             => '允许的最大差异为 :amount。请联系经理接受结账差异。',
    ],

    'invoicer' => [
        'customer-required' => '订单 :order 需要先指定客户才能开票。',
        'journal-missing'   => '为收银台设置发票日记账。',
        'session-closed'    => '订单 :order 属于已关闭会话，且已计入结账凭证。',
    ],

    'session-workflow' => [
        'open' => [
            'already-open' => ':config 已有正在进行的班次。',
            'inactive'     => ':config 收银机未启用，无法打开。',
        ],

        'assert-open' => [
            'not-open' => '会话 :session 未打开。',
        ],

        'assert-state' => [
            'invalid' => '会话 :session 无法从 :state 转换。',
        ],

        'discard' => [
            'not-discardable' => '会话 :name 已有活动记录，必须关闭，不能丢弃。',
        ],

        'cash-movement' => [
            'invalid-amount' => '现金变动金额必须大于零。',
        ],
    ],
];
