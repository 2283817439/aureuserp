<?php

return [
    'title'        => '会话',
    'plural-title' => '会话',

    'log-attributes' => [
        'name'                  => '会话',
        'state'                 => '状态',
        'cash-balance-start'    => '期初余额',
        'cash-balance-end-real' => '盘点余额',
        'cash-difference'       => '差异',
    ],

    'chatter' => [
        'opening' => [
            'difference' => '开业现金差异：:amount',
            'expected'   => '开业现金预期：:amount',
            'counted'    => '开业现金实点：:amount',
            'message'    => '开业控制消息：:message',
        ],

        'closing' => [
            'difference' => '关账差异：:amount',
            'expected'   => '关账预期：:amount',
            'counted'    => '关账盘点：:amount',
            'message'    => '关账控制消息：:message',
        ],

        'cash-movement' => [
            'in'     => '现金存入：:amount',
            'out'    => '现金取出：:amount',
            'reason' => '原因：:reason',
        ],
    ],
];
