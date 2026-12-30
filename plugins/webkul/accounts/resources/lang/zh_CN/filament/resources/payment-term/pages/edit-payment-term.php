<?php

return [
    'notification' => [
        'success' => [
            'title' => '付款条件已更新',
            'body'  => '付款条款已成功更新。',
        ],

        'validation-error' => [
            'title' => '验证错误',
            'body'  => '到期条款必须至少有一行百分比，且百分比合计必须为 100%。',
        ],
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '付款条款已删除',
                'body'  => '付款条件已成功删除。',
            ],
        ],
    ],
];
