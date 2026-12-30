<?php

return [
    'title'         => '重置密码',
    'heading'       => '重置密码',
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
        'password' => [
            'label'                => '新密码',
            'validation_attribute' => '密码',
        ],
        'password_confirmation' => [
            'label' => '确认新密码',
        ],
        'actions' => [
            'reset' => [
                'label' => '重置密码',
            ],
        ],
    ],
];
