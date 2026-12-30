<?php

return [
    'notification' => [
        'success' => [
            'title' => '休假已创建',
            'body'  => '休假已成功创建。',
        ],

        'overlap' => [
            'title' => '休假申请重叠',
            'body'  => '所选休假日期与现有申请重叠。请选择其他日期。',
        ],

        'warning' => [
            'title' => '您没有员工账户',
            'body'  => '您没有员工账户。请联系管理员。',
        ],

        'invalid_half_day_leave' => [
            'title' => '休假申请无效',
            'body'  => '半天休假只能申请单日。',
        ],

        'leave_request_denied_no_allocation' => [
            'title' => '休假申请已拒绝',
            'body'  => '您没有 :leaveType 的已分配休假。',
        ],

        'leave_request_denied_insufficient_balance' => [
            'title' => '休假申请已拒绝',
            'body'  => '休假余额不足。您有 :available_balance 天可用。已申请：:requested_days 天。',
        ],
    ],
];
