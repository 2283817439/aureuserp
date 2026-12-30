<?php

    return [
        'setup' => [
            'title'               => '关注者',
            'submit-action-title' => '添加关注者',
            'tooltip'             => '添加关注者',

            'deleted'             => '已删除',

            'form' => [
                'fields' => [
                    'recipients'  => '收件人',
                    'notify-user' => '通知用户',
                    'add-a-note'  => '添加备注',
                ],
            ],

            'actions' => [
                'notification' => [
                    'success' => [
                        'title' => '已添加关注者',
                        'body'  => '关注者已成功添加。',
                    ],

                    'partial_message' => [
                        'title'    => '消息已发送并附通知',
                        'single'   => '有 :count 位关注者因缺少电子邮箱而未收到通知：:names',
                        'multiple' => '有 :count 位关注者因缺少电子邮箱而未收到通知：:names',
                    ],

                    'error' => [
                        'title' => '添加关注者出错',
                        'body'  => '添加“:partner”为关注者失败',
                    ],
                ],

                'mail' => [
                    'subject' => '邀请关注 :model：:department',
                ],
            ],
        ],
    ];
