<?php

return [
    'notification' => [
        'title' => '用户已更新',
        'body'  => '用户已成功更新。',
    ],

    'header-actions' => [
        'change-password' => [
            'label' => '修改密码',

            'notification' => [
                'title' => '密码已更改',
                'body'  => '密码已成功更改。',
            ],

            'form' => [
                'new-password'         => '新密码',
                'confirm-new-password' => '确认新密码',
            ],
        ],

        'delete' => [
            'notification' => [
                'title' => '用户已删除',
                'body'  => '用户已成功删除。',
                'error' => [
                    'title' => '用户无法删除',
                    'body'  => '这是默认用户，或者您不能删除自己。',
                ],
            ],
        ],
    ],
];
