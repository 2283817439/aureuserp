<?php

return [
    'title' => '职位',

    'navigation' => [
        'title' => '职位',
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'manager-name' => '经理',
            'company-name' => '公司',
        ],

        'actions' => [
            'applications' => [
                'new-applications' => ':count 份新申请',
            ],

            'to-recruitment' => [
                'to-recruitment' => '待招聘 :count 个',
            ],

            'total-application' => [
                'total-application' => ':count 份申请',
            ],
        ],
    ],

];
