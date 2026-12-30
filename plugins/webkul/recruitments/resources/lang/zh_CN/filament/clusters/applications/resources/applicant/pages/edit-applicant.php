<?php

return [
    'create-employee' => '创建员工',
    'goto-employee'   => '转到员工',

    'notification' => [
        'title' => '申请人已更新',
        'body'  => '应聘者已成功更新。',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '申请人已删除',
                'body'  => '申请人已成功删除。',
            ],
        ],
        'force-delete' => [
            'notification' => [
                'title' => '申请人已删除',
                'body'  => '应聘者已成功强制删除。',
            ],
        ],

        'restore' => [
            'notification' => [
                'title' => '申请人已恢复',
                'body'  => '应聘者已成功恢复。',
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
            'title'        => '重新打开申请人',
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

        'application-confirm' => [
            'subject' => '您的职位申请：:job_position',
        ],
        'interviewer-assigned' => [
            'subject' => '您已被分配给申请人 :applicant。',
        ],
    ],
];
