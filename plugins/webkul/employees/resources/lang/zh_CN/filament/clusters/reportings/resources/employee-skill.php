<?php

return [
    'title' => '技能',

    'navigation' => [
        'title' => '技能',
    ],

    'form' => [
        'sections' => [
            'skill-details' => [
                'title' => '技能详情',

                'fields' => [
                    'employee'       => '员工',
                    'skill'          => '技能',
                    'skill-level'    => '等级',
                    'skill-type'     => '技能类型',
                ],
            ],
            'addition-information' => [
                'title' => '附加信息',

                'fields' => [
                    'created-by' => '创建人',
                    'updated-by' => '更新人',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'              => 'ID',
            'employee'        => '员工',
            'skill'           => '技能',
            'skill-level'     => '等级',
            'skill-type'      => '技能类型',
            'user'            => '用户',
            'proficiency'     => '熟练程度',
            'created-by'      => '创建人',
            'created-at'      => '创建时间',
        ],

        'filters' => [
            'employee'        => '员工',
            'skill'           => '技能',
            'skill-level'     => '等级',
            'skill-type'      => '技能类型',
            'user'            => '用户',
            'created-by'      => '创建人',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'groups' => [
            'employee'   => '员工',
            'skill-type' => '技能类型',
        ],
    ],

    'infolist' => [
        'sections' => [
            'skill-details' => [
                'title' => '技能详情',

                'entries' => [
                    'employee'        => '员工',
                    'skill'           => '技能',
                    'skill-level'     => '等级',
                    'skill-type'      => '技能类型',
                ],
            ],

            'additional-information' => [
                'title' => '附加信息',

                'entries' => [
                    'created-by' => '创建人',
                    'updated-by' => '更新人',
                ],
            ],
        ],
    ],
];
