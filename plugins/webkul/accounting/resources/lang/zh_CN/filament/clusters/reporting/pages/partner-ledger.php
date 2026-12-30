<?php

return [
    'filters' => [
        'ranges' => [
            'today'        => '今天',
            'yesterday'    => '昨天',
            'this-month'   => '本月',
            'last-month'   => '上月',
            'this-quarter' => '本季度',
            'last-quarter' => '上季度',
            'this-year'    => '今年',
            'last-year'    => '去年',
        ],
    ],

    'table' => [
        'total' => '合作伙伴分类账合计',
        'empty' => '本期没有发生交易的合作伙伴',
    ],

    'pdf' => [
        'period'       => '从 :from 到 :to',
        'currency'     => '金额（:currency）',
        'page'         => '页面',
        'generated-on' => '生成于 :date',
    ],
];
