<?php

return [
    'global-search' => [
        'zip-from' => '邮编起始',
        'zip-to'   => '邮编截止',
        'name'     => '名称',
    ],

    'form' => [
        'fields' => [
            'name'                   => '名称',
            'foreign-vat'            => '国外增值税',
            'country'                => '国家',
            'country-group'          => '国家组',
            'zip-from'               => '邮编起始',
            'zip-to'                 => '邮编截止',
            'detect-automatically'   => '自动检测',
            'notes'                  => '备注',
            'company'                => '公司',
        ],
        'tabs' => [
            'account-mapping' => [
                'table' => [
                    'columns' => [
                        'source-account'      => '源账户',
                        'destination-account' => '目标科目',
                    ],
                ],

            ],
            'tax-mapping' => [
                'table' => [
                    'columns' => [
                        'tax-source'      => '税的来源',
                        'tax-destination' => '税的目标',
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'                 => '名称',
            'company'              => '公司',
            'country'              => '国家',
            'country-group'        => '国家组',
            'created-by'           => '创建人',
            'zip-from'             => '邮编起始',
            'zip-to'               => '邮编截止',
            'status'               => '状态',
            'detect-automatically' => '自动检测',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '税务立场已删除',
                    'body'  => '税务立场已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '税务立场已删除',
                    'body'  => '财政状况已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'                 => '名称',
            'foreign-vat'          => '国外增值税',
            'country'              => '国家',
            'country-group'        => '国家组',
            'zip-from'             => '邮编起始',
            'zip-to'               => '邮编截止',
            'detect-automatically' => '自动检测',
            'notes'                => '备注',
        ],
    ],
];
