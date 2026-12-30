<?php

return [
    'title'         => '忘记密码',
    'heading'       => '忘记密码',
    'notifications' => [
        'throttled' => [
            'title' => '尝试次数过多。请在 :seconds 秒后重试。',
            'body'  => '请等待 :seconds 秒（:minutes 分钟）后再试。',
        ],
    ],
    'form' => [
        'email' => [
            'label' => '电子邮箱地址',
        ],
        'actions' => [
            'request' => [
                'label' => '发送重置链接',
            ],
        ],
    ],
    'actions' => [
        'login' => [
            'label' => '返回登录',
        ],
    ],
];
