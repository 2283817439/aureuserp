<?php

return [
    'title' => '管理仓库',

    'form' => [
        'enable-locations'                      => '库位',
        'enable-locations-helper-text'          => '跟踪产品在仓库中的库位',
        'configure-locations'                   => '配置库位',
        'enable-multi-steps-routes'             => '多步路线',
        'enable-multi-steps-routes-helper-text' => '使用您自己的路线管理产品在仓库之间的调拨',
        'configure-routes'                      => '配置仓库路线',
    ],

    'before-save' => [
        'notification' => [
            'warning' => [
                'title' => '有多个仓库',
                'body'  => '如果您有多个仓库，则无法停用多库位功能。',
            ],
        ],
    ],
];
