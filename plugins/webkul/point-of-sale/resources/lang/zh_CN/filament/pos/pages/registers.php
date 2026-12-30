<?php

return [
    'title' => '登记簿',

    'navigation' => [
        'label' => '登记簿',
    ],

    'session' => [
        'open'   => '由 :name 打开',
        'closed' => '已关闭',
    ],

    'actions' => [
        'open'   => '开班',
        'resume' => '简历',

        'discard' => [
            'label'        => '放弃会话',
            'heading'      => '放弃此会话？',
            'description'  => '收银机已打开但尚未售出任何商品。丢弃将删除该会话，以便重新干净地打开。',
            'confirm'      => '放弃',

            'notification' => [
                'title' => '会话已丢弃',
            ],
        ],
    ],

    'empty' => [
        'heading'     => '没有可用的收银台',
        'description' => '在后台创建一个启用的收银台以开始销售。',
    ],
];
