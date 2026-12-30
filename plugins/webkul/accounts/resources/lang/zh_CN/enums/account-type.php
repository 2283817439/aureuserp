<?php

return [
    'assets' => [
        'label'   => '资产',
        'options' => [
            'receivable'  => '应收',
            'cash'        => '银行与现金',
            'current'     => '流动资产',
            'non-current' => '非流动资产',
            'prepayments' => '预付款',
            'fixed'       => '固定资产',
        ],
    ],

    'liabilities' => [
        'label'   => '负债',
        'options' => [
            'payable'     => '应付',
            'credit-card' => '信用卡',
            'current'     => '流动负债',
            'non-current' => '非流动负债',
        ],
    ],

    'equity' => [
        'label'   => '所有者权益',
        'options' => [
            'equity'     => '所有者权益',
            'unaffected' => '本年收益',
        ],
    ],

    'income' => [
        'label'   => '收入',
        'options' => [
            'income' => '收入',
            'other'  => '其他收入',
        ],
    ],

    'expenses' => [
        'label'   => '费用',
        'options' => [
            'expense'      => '费用',
            'depreciation' => '折旧',
            'direct-cost'  => '收入成本',
        ],
    ],

    'off-balance' => [
        'label'   => '表外',
        'options' => [
            'off-balance' => '表外',
        ],
    ],
];
