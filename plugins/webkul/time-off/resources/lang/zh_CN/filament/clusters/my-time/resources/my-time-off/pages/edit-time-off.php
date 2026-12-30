<?php

return [
    'notification' => [
        'title'              => '休假已更新',
        'body'               => '休假已成功更新。',
        'action_not_allowed' => [
            'title' => '不允许此操作',
            'body'  => '您无法修改此休假申请，因为它处于锁定状态。',
        ],
        'overlap' => [
            'title' => '休假申请重叠',
            'body'  => '所选休假日期与现有申请重叠。请选择其他日期。',
        ],
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => '休假已删除',
                'body'  => '休假已成功删除。',
            ],
        ],
    ],
];
