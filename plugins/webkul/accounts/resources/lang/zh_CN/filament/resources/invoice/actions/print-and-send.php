<?php

return [
    'title' => '打印并发送',

    'modal' => [
        'title' => '预览发票',

        'form' => [
            'partners'    => '客户',
            'subject'     => '主题',
            'description' => '描述',
            'files'       => '附件',
        ],

        'action' => [
            'submit' => [
                'title' => '发送',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => '发票已发送',
                'body'  => '发票已成功发送。',
            ],

            'invoice-not-sent' => [
                'title' => '发票未发送',
                'body'  => '所选收件人均无邮箱地址。',
            ],

            'invoice-failed' => [
                'title' => '无法发送发票',
                'body'  => '无法将发票投递至：:failures',
                'item'  => ':partner（:reason）',
            ],
        ],
    ],
];
