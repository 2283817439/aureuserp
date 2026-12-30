<?php

return [
    'title'    => '登录',
    'heading'  => '登录',
    'messages' => [
        'failed' => '这些凭据与我们的记录不匹配。',
    ],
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
            'label' => '密码',
        ],
        'remember' => [
            'label' => '记住我',
        ],
        'actions' => [
            'authenticate' => [
                'label' => '登录',
            ],
        ],
    ],
    'actions' => [
        'register' => [
            'before' => '还没有账号？',
            'label'  => '创建账户',
        ],
        'request_password_reset' => [
            'label' => '忘记密码？',
        ],
    ],
];
