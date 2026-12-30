<?php

return [
    'heading' => '动态讨论',

    'placeholders' => [
        'no-record-found' => '未找到记录。',
        'loading'         => '正在加载讨论区……',
    ],

    'activity-infolist' => [
        'title' => '活动',
    ],

    'cancel-activity-plan-action' => [
        'title' => '取消活动',
    ],

    'delete-message-action' => [
        'title' => '删除消息',
    ],

    'edit-activity' => [
        'title' => '编辑活动',

        'form' => [
            'fields' => [
                'activity-type' => '活动类型',
                'due-date'      => '到期日',
                'summary'       => '摘要',
                'assigned-to'   => '指派给',

                'message-placeholder' => '在此输入您的消息...',
            ],
        ],

        'action' => [
            'notification' => [
                'success' => [
                    'title' => '活动已更新',
                    'body'  => '活动已成功更新。',
                ],
            ],
        ],
    ],

    'process-message' => [
        'original-note' => '<br><div><span class="font-bold">原始备注</span>: :body</div>',
        'original-note' => '<br><div><span class="font-bold">原始备注</span>: :body</div>',
        'feedback'      => '<div><span class="font-bold">反馈</span>：<p>:feedback</p></div>',
    ],

    'mark-as-done' => [
        'title'   => '标记为已完成',
        'actions' => [
            'done' => [
                'label' => '已完成',
            ],
        ],
        'form'  => [
            'fields' => [
                'feedback' => '反馈',
            ],
        ],

        'footer-actions' => [
            'label' => '完成并安排下一步',

            'actions' => [
                'notification' => [
                    'mark-as-done' => [
                        'title' => '将活动标记为完成',
                        'body'  => '活动已成功标记为完成。',
                    ],
                ],
            ],
        ],
    ],
];
