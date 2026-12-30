<?php

return [
    'setup' => [
        'title'        => '日志备注',
        'submit-title' => '日志',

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
                    'title' => '日志备注已添加',
                    'body'  => '您的日志备注已成功添加。',
                ],

                'error' => [
                    'title' => '添加日志出错',
                    'body'  => '添加日志备注失败',
                ],
            ],
        ],
    ],
];
