<?php

return [
    'navigation' => [
        'title' => '订单',
    ],

    'title' => '订单分析',

    'filters' => [
        'heading'       => '筛选条件',
        'all-terminals' => '所有终端',
        'day'           => '按天',
        'week'          => '按周',
        'month'         => '按月',
    ],

    'table' => [
        'heading' => '订单',
        'total'   => '合计',
        'empty'   => '本期无订单。',

        'columns' => [
            'period'  => '期间',
            'orders'  => '订单',
            'untaxed' => '不含税',
            'taxes'   => '税',
            'total'   => '合计',
            'margin'  => '毛利',
        ],
    ],

    'average' => '平均订单金额：:amount',
];
