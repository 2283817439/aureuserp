<?php

return [
    'title'                   => '个人资料',
    'heading'                 => '个人资料',
    'subheading'              => '管理您的账户设置和偏好。',
    'information_section'     => '个人资料信息',
    'information_description' => '更新您账户的个人资料和电子邮箱地址。',

    'notification' => [
        'success' => [
            'title' => '个人资料已更新',
            'body'  => '您的个人资料已成功更新。',
        ],

        'error' => [
            'title' => '个人资料更新失败',
            'body'  => '更新个人资料时出错。',
        ],

        'validation-error' => [
            'title' => '验证错误',
        ],
    ],

    'actions' => [
        'save' => '保存更改',
    ],

    'fields' => [
        'avatar'          => '个人资料照片',
        'name'            => '名称',
        'email'           => '电子邮箱',
        'language'        => '首选语言',
        'language_helper' => '管理界面将以此语言显示。',
    ],

    'password' => [
        'section'     => '更新密码',
        'description' => '请确保您的账户使用足够长且随机的密码，以保障安全。',
        'current'     => '当前密码',
        'new'         => '新密码',
        'confirm'     => '确认密码',
        'helper'      => '长度至少为 8 个字符。',

        'errors' => [
            'current-required'  => '当前密码为必填项。',
            'current-incorrect' => '当前密码不正确。请重试。',
            'same-as-current'   => '新密码必须与当前密码不同。',
        ],

        'current-helper' => '请输入当前密码以验证您的身份。',

        'notification' => [
            'success' => [
                'title' => '密码已更新',
                'body'  => '您的密码已成功更新。',
            ],

            'error' => [
                'title' => '密码更新失败',
                'body'  => '更新密码时出错。',
            ],
        ],
    ],
];
