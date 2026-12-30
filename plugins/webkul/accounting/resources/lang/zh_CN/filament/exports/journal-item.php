<?php

return [
    'columns' => [
        'number'           => '编号',
        'date'             => '日期',
        'account'          => '科目',
        'partner'          => '合作伙伴',
        'label'            => '标签',
        'reference'        => '编号',
        'journal'          => '日记账',
        'debit'            => '借方',
        'credit'           => '贷方',
        'balance'          => '余额',
        'currency'         => '货币',
        'company'          => '公司',
        'status'           => '状态',
        'amount-currency'  => '货币金额',
        'amount-residual'  => '剩余金额',
        'reconciled'       => '已核销',
        'due-date'         => '到期日',
    ],

    'values' => [
        'yes' => '是',
        'no'  => '否',
    ],

    'notification' => [
        'completed' => '您的日记账项目导出已完成，已导出 :count 行。',
        'failed'    => ':count 行导出失败。',
    ],
];
