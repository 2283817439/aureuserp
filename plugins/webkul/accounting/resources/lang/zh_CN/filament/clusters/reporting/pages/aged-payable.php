<?php

return [
    'heading' => ':report - 截至 :date',
    'as-of'   => '截至 :date',

    'table' => [
        'columns' => [
            'at-date'      => '截至日期',
            'period-range' => ':from-:to',
            'older'        => '更早',
            'older-than'   => ':days+',
        ],
    ],

    'totals' => [
        'total' => '应付账款账龄合计',
    ],

    'messages' => [
        'unposted-entries' => '此期间之前或期间内存在未过账的记账凭证。',
        'empty'            => '未找到符合所选条件的应付款。',
    ],

    'footer' => [
        'generated-on' => '生成于 :date',
    ],
];
