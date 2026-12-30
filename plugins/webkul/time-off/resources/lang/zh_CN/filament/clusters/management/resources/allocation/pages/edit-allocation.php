<?php

return [
    'notification' => [
        'title' => '分配已更新',
        'body'  => '分配已成功更新。',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '分配已删除',
                'body'  => '分配已成功删除。',
            ],
        ],
        'approved' => [
            'title' => '已批准',

            'notification' => [
                'title' => '分配已批准',
                'body'  => '分配已成功批准。',
            ],
        ],
        'refuse' => [
            'title' => '拒绝',

            'notification' => [
                'title' => '分配已拒绝',
                'body'  => '分配已成功拒绝。',
            ],
        ],
        'mark-as-ready-to-confirm' => [
            'title' => '标记为待确认',

            'notification' => [
                'title' => '已标记为待确认',
                'body'  => '分配已成功标记为可确认。',
            ],
        ],
    ],
];
