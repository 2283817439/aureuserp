<?php

return [
    'title'         => '登记',
    'heading'       => '登记',
    'notifications' => [
        'throttled' => [
            'title' => '尝试次数过多。请在 :seconds 秒后重试。',
            'body'  => '请等待 :seconds 秒（:minutes 分钟）后再试。',
        ],
    ],
    'form' => [
        'name' => [
            'label' => '名称',
        ],
        'email' => [
            'label' => '电子邮箱地址',
        ],
        'password' => [
            'label'                => '密码',
            'validation_attribute' => '密码',
        ],
        'password_confirmation' => [
            'label' => '确认密码',
        ],
        'actions' => [
            'register' => [
                'label' => '创建账户',
            ],
        ],
    ],
    'actions' => [
        'login' => [
            'before' => '已有账号？',
            'label'  => '登录',
        ],
    ],
];
