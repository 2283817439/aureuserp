<?php

return [
    'label' => '创建供应商账单',

    'action' => [
        'notification' => [
            'warning' => [
                'title' => '没有可开票明细行',
                'body'  => '没有可开票明细行，请确保已收到数量。',
            ],

            'missing-journal' => [
                'title' => '会计尚未设置',
            ],

            'success' => [
                'title' => '供应商账单已创建',
                'body'  => '供应商账单已成功创建。',
            ],
        ],
    ],
];
