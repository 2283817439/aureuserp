<?php

return [
    'navigation' => [
        'title' => '备餐打印机',
        'group' => '收银台',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'         => '名称',
                    'printer-type' => '打印机类型',
                    'proxy-ip'     => '代理 IP',
                    'company'      => '公司',
                    'categories'   => '已打印类别',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'         => '名称',
                    'printer-type' => '打印机类型',
                    'proxy-ip'     => 'IP 地址',
                    'company-name' => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'printer-type' => '打印机类型',
            'proxy-ip'     => '代理 IP',
            'categories'   => '类别',
            'company'      => '公司',
        ],

        'filters' => [
            'printer-type' => '打印机类型',
        ],
    ],
];
