<?php

return [
    'title'        => '生产订单',

    'header-actions' => [
        'create' => [
            'label' => '创建生产订单',
        ],
    ],

    'tabs' => [
        'todo'        => '待办',
        'done'        => '已完成',
        'cancelled'   => '已取消',
        'planned'     => '已计划',
        'draft'       => '草稿',
        'confirmed'   => '已确认',
        'in-progress' => '进行中',
        'to-close'    => '待关闭',
        'mo-pending'  => '生产订单待处理',
        'mo-ready'    => '生产订单已就绪',
        'my-mos'      => '我的生产订单',
        'late'        => '迟到',
    ],

    'notification' => [
        'title' => '生产订单已创建',
        'body'  => '生产订单已成功创建。',
    ],
];
