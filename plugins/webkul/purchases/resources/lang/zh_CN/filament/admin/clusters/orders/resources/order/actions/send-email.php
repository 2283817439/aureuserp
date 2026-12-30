<?php

return [
    'label'        => '通过电子邮件发送',
    'resend-label' => '通过电子邮件重新发送',

    'form' => [
        'fields' => [
            'to'      => '至',
            'subject' => '主题',
            'message' => '消息',
        ],
    ],

    'action' => [
        'notification' => [
            'success' => [
                'title' => '电子邮件已发送',
                'body'  => '邮件已成功发送。',
            ],

            'warning' => [
                'title' => '部分邮件未发送',
                'body'  => '部分供应商因没有电子邮箱地址而不会收到邮件。',
            ],

            'danger' => [
                'title' => '电子邮件未发送',
                'body'  => '请为所选供应商添加电子邮箱地址后重试。',
            ],
        ],
    ],
];
