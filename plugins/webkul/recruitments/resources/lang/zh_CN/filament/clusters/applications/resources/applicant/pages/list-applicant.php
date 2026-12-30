<?php

return [
    'notification' => [
        'title' => '申请人已创建',
        'body'  => '应聘者已成功创建。',
    ],

    'tabs' => [
        'my-applicants'          => '我的申请人',
        'un-assigned'            => '未分配',
        'in-progress'            => '进行中',
        'hired'                  => '已录用',
        'refused'                => '已拒绝',
        'archived'               => '已归档',
        'blocked'                => '已阻拦',
        'directly-available'     => '可直接使用',
        'created-recently'       => '最近创建',
        'stage-updated-recently' => '阶段最近已更新',
    ],

    'header-actions' => [
        'create-applicant' => [
            'label' => '新建申请人',

            'modal-title' => '创建申请人',

            'form' => [
                'fields' => [
                    'candidate' => '候选人',
                ],
            ],
        ],
    ],
];
