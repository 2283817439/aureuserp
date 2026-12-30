<?php

return [
    'columns' => [
        'invoice-date' => '发票日期',
        'date'         => '日期',
        'number'       => '编号',
        'partner'      => '合作伙伴',
        'reference'    => '编号',
        'journal'      => '日记账',
        'company'      => '公司',
        'total'        => '合计',
        'state'        => '状态',
        'checked'      => '已核对',
    ],

    'values' => [
        'yes' => '是',
        'no'  => '否',
    ],

    'notification' => [
        'completed' => '您的记账凭证导出已完成，已导出 :count 行。',
        'failed'    => ':count 行导出失败。',
    ],
];
