<?php

return [
    'setup' => [
        'title'        => '发送消息',
        'submit-title' => '发送',

        'form' => [
            'fields' => [
                'hide-subject'            => '隐藏主题',
                'add-subject'             => '添加主题',
                'subject'                 => '主题',
                'write-message-here'      => '在此输入您的消息',
                'attachments-helper-text' => '最大文件大小：10MB。允许的类型：图片、PDF、Word、Excel、文本',
            ],
        ],

        'actions' => [
            'notification' => [
                'success' => [
                    'title' => '消息已发送',
                    'body'  => '您的消息已成功发送。',
                ],

                'error' => [
                    'title' => '发送消息出错',
                    'body'  => '发送消息失败',
                ],
            ],

            'mail' => [
                'subject' => ':record_name',
            ],
        ],
    ],
];
