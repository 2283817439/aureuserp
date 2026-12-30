<?php

return [
    'title' => '重置为草稿',

    'validation' => [
        'notification' => [
            'error' => [
                'invalid-state' => [
                    'title' => '记账凭证状态无效',
                    'body'  => '只有已过账或已取消的记账凭证才能重置为草稿。',
                ],
            ],
        ],
    ],
];
