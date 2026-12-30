<?php

return [
    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '申请人已删除',
                'body'  => '申请人已成功删除。',
            ],
        ],

        'refuse' => [
            'title'        => '拒绝原因',
            'form'         => [
                'fields' => [
                    'notify'   => '通知',
                    'email-to' => '收件人邮箱',
                ],
            ],
            'notification' => [
                'title' => '申请人已拒绝',
                'body'  => '申请人已成功拒绝。',
            ],
        ],

        'reopen' => [
            'title'        => '从拒绝中恢复应聘者',
            'notification' => [
                'title' => '申请人已重新打开',
                'body'  => '申请人已成功重新打开。',
            ],
        ],

        'state' => [
            'notification' => [
                'title' => '申请人状态已更新',
                'body'  => '申请人状态已成功更新。',
            ],
        ],
    ],

    'mail' => [
        'application-refused' => [
            'subject' => '您的求职申请：:application',
        ],
    ],
];
