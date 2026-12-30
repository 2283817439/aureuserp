<?php

return [
    'tooltip' => '筛选条件',

    'fields'  => [
        'search'             => '搜索',
        'search-placeholder' => '搜索消息...',
        'type'               => '类型',
        'date'               => '日期',
        'sort-by'            => '排序方式',
        'pinned-only'        => '仅已置顶',
    ],
    'type-options' => [
        'all'          => '全部类型',
        'note'         => '备注',
        'comment'      => '评论',
        'notification' => '通知',
        'activity'     => '活动',
    ],
    'date-options' => [
        ''          => '任意时间',
        'today'     => '今天',
        'yesterday' => '昨天',
        'week'      => '最近 7 天',
        'month'     => '最近 30 天',
        'quarter'   => '最近 3 个月',
        'year'      => '去年',
    ],
    'sort-options' => [
        'created_at_desc' => '最新优先',
        'created_at_asc'  => '最早优先',
        'updated_at_desc' => '最近更新',
        'priority'        => '优先级',
    ],
    'actions' => [
        'apply' => '应用筛选',
    ],
];
