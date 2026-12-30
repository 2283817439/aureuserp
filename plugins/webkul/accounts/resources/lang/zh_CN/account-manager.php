<?php

return [
    'post-action-validate' => [
        'customer-required'    => '请提供有效的客户，以继续验证客户发票。',
        'vendor-required'      => '请提供有效的供应商，以继续验证供应商账单。',
        'bank-archived'        => '附加到此发票的所选合作伙伴银行账户已归档。',
        'negative-amount'      => '发票合计金额为负数时无法确认。',
        'date-required'        => '请提供有效的供应商账单/退款日期，以继续验证供应商账单/退款。',
        'currency-archived'    => '您无法确认使用已归档货币的发票。',
        'account-deprecated'   => '此发票中有一行或多行使用了已弃用的科目。',
        'lines-required'       => '请至少为发票添加一行。',
        'draft-state-required' => '只有草稿状态的发票才能确认。',
        'journal-archived'     => '您无法确认使用已归档日记账的发票。',
        'unbalanced'           => '此记账凭证不平衡，无法过账。借方合计必须等于贷方合计。',
    ],

    'documents' => [
        'titles' => [
            'invoice'     => '发票 ID #:name',
            'bill'        => '供应商账单 ID #:name',
            'refund'      => '退款 ID #:name',
            'credit-note' => '贷项通知单 ID #:name',
        ],

        'labels' => [
            'invoice-date'          => '发票日期',
            'bill-date'             => '日期',
            'refund-date'           => '退款日期',
            'credit-note-date'      => '贷项通知单日期',
            'source'                => '来源',
            'due-date'              => '到期日',
            'product'               => '产品',
            'quantity'              => '数量',
            'unit'                  => '单位',
            'unit-price'            => '单价',
            'subtotal'              => '小计',
            'tax'                   => '税',
            'discount'              => '折扣',
            'discount-percentage'   => '折扣 %',
            'taxes'                 => '税',
            'amount'                => '金额',
            'grand-total'           => '总计',
            'payment-information'   => '付款信息',
            'payment-communication' => '付款附言',
            'account-details'       => '在此账户详情中：',
        ],
    ],
];
