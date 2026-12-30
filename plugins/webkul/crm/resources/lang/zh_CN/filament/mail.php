<?php

return [
    'alias' => [
        'section'             => '电子邮件别名',
        'section-description' => '发送至此地址的邮件将在本团队中创建线索。',
        'name'                => '电子邮件别名',
        'name-helper'         => '@ 之前的部分，例如“sales”。',
        'name-invalid'        => '仅使用字母、数字、点、连字符或下划线。',
        'name-taken'          => '此别名已被其他销售团队使用。',
        'domain'              => '别名域名',
        'domain-helper'       => '@ 之后的部分，例如“yourcompany.com”。接收邮件服务器的邮箱必须能接收发往该域名的邮件。',
        'domain-invalid'      => '请输入域名，例如 yourcompany.com。',
        'contact'             => '接受来自以下地址的邮件',
    ],

    'reasons' => [
        'no-sender'   => '邮件没有有效的发件人地址。',
        'auto-reply'  => '自动回复（外出、退信或邮件列表）。',
        'from-alias'  => '由销售团队别名之一发送（邮件循环）。',
        'no-alias'    => '未发送到任何销售团队别名。',
        'not-allowed' => '发件人不被别名允许（“接受来自以下联系人的邮件”：:contact）。',
    ],

    'errors' => [
        'no-imap'    => '服务器上未安装 PHP imap 扩展。',
        'connection' => '无法连接邮件服务器。',
    ],

    'chatter' => [
        'from' => '发件人：',
    ],

    'no-subject' => '来自 :email 的邮件',
];
