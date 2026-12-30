<?php

return [
    'notification' => [
        'title' => '休假类型已更新',
        'body'  => '休假类型已成功更新。',

        'allocation-locked' => [
            'title' => '分配需求已锁定',
            'body'  => '一旦已休过某类型的假，该休假类型的分配要求便无法更改。',
        ],
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '休假类型已删除',
                'body'  => '休假类型已成功删除。',
            ],
        ],
    ],
];
