<?php

return [
    'group' => [
        'label' => '门户访问',
    ],

    'grant' => [
        'label' => '授予门户访问权限',

        'modal' => [
            'heading'     => '授予门户访问权限',
            'description' => '将向 :email 发送邀请邮件，其中包含设置客户门户密码的链接。',
        ],

        'notification' => [
            'email-missing' => [
                'title' => '邮箱地址为必填项',
                'body'  => '在授予门户访问权限前，请为此联系人添加电子邮箱地址。',
            ],

            'email-taken' => [
                'title' => '邮箱地址已被使用',
                'body'  => '另一位具有门户访问权限的联系人已在使用此邮箱地址。',
            ],

            'granted' => [
                'title' => '门户访问已授予',
                'body'  => '已向 :email 发送设置密码的邀请。',
            ],

            'email-failed' => [
                'title' => '门户访问已授予，但邀请邮件无法发送',
            ],
        ],
    ],

    'change-password' => [
        'label' => '修改密码',

        'modal' => [
            'heading'     => '修改门户密码',
            'description' => '为 :email 设置新的客户门户密码。',
        ],

        'form' => [
            'password' => [
                'label' => '新密码',
            ],

            'password-confirmation' => [
                'label' => '确认新密码',
            ],
        ],

        'notification' => [
            'changed' => [
                'title' => '门户密码已更改',
                'body'  => '该联系人现在可使用新密码登录客户门户。',
            ],
        ],
    ],

    'password-reset' => [
        'label' => '发送密码重置',

        'modal' => [
            'heading'     => '发送密码重置',
            'description' => '密码重置链接将发送至 :email。',
        ],

        'notification' => [
            'sent' => [
                'title' => '密码重置链接已发送',
                'body'  => '密码重置链接已发送至 :email。',
            ],

            'failed' => [
                'title' => '无法发送密码重置链接',
            ],
        ],
    ],

    'revoke' => [
        'label' => '撤销门户访问权限',

        'modal' => [
            'heading'     => '撤销门户访问权限',
            'description' => '该联系人将无法再登录客户门户。所有待处理的密码重置链接将失效。',
        ],

        'notification' => [
            'revoked' => [
                'title' => '门户访问已撤销',
                'body'  => '该联系人已无法登录客户门户。',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'portal-access' => '门户访问',
        ],

        'filters' => [
            'portal-access' => '门户访问',
        ],
    ],

    'infolist' => [
        'section' => [
            'title' => '客户门户',
        ],

        'entries' => [
            'status' => [
                'label'   => '门户访问',
                'granted' => '已授予',
                'none'    => '未批准',
            ],

            'email-verified-at' => [
                'label'       => '邮箱验证时间',
                'placeholder' => '从不',
            ],

            'last-login-at' => [
                'label'       => '上次门户登录',
                'placeholder' => '从不',
            ],
        ],
    ],
];
