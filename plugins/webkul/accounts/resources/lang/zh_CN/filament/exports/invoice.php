<?php

return [
    'columns' => [
        'number'           => '编号',
        'state'            => '状态',
        'customer'         => '客户',
        'invoice-date'     => '发票日期',
        'due-date'         => '到期日',
        'tax-excluded'     => '不含税',
        'tax'              => '税',
        'total'            => '合计',
        'amount-due'       => '应付金额',
        'payment-state'    => '付款状态',
        'checked'          => '已核对',
        'accounting-date'  => '会计日期',
        'source-document'  => '源单据',
        'reference'        => '编号',
        'sales-person'     => '销售员',
        'invoice-currency' => '发票货币',
    ],

    'values' => [
        'yes' => '是',
        'no'  => '否',
    ],

    'notification' => [
        'completed' => '您的发票导出已完成，已导出 :count 行。',
        'failed'    => ':count 行导出失败。',
    ],
];
