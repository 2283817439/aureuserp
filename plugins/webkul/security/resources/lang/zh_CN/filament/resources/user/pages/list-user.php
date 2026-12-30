<?php

return [
    'tabs' => [
        'all'      => '所有用户',
        'archived' => '已归档的用户',
    ],

    'header-actions' => [
        'invite' => [
            'title' => '邀请用户',
            'modal' => [
                'submit-action-label' => '邀请用户',
            ],
            'form' => [
                'email' => '电子邮箱',
            ],
            'notification' => [
                'success' => [
                    'title' => '用户已受邀',
                    'body'  => '用户已成功受邀',
                ],
                'error' => [
                    'title' => '用户邀请失败',
                    'body'  => '系统在尝试发送用户邀请时遇到意外错误。',
                ],

                'default-company-error' => [
                    'title' => '未设置默认公司',
                    'body'  => '邀请用户前，请先在设置中设置默认公司。',
                ],
            ],
        ],

        'create' => [
            'label' => '新建用户',
        ],
    ],
];
