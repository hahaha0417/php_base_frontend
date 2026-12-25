<?php

// 以完整命令為鍵；values 的鍵對應 schedule_base_setting.php 的參數鍵。
return [
    'php artisan app:hahaha-cache-node-project-analysis' => [
        [
            'label' => '包含測試並重新產生',
            'values' => ['opt_with-tests' => '1', 'opt_force' => '11'],
        ],
    ],
];
