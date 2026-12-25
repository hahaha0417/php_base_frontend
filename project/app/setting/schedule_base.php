<?php

return array (
  0 => 
  array (
    'id' => 'sample-1',
    'order' => 1,
    'category' => '系統維護',
    'name' => '清理過期資料',
    'description' => '清除已過期的暫存資料。',
    'locked' => false,
    'expression' => '0 2 * * *',
    'command' => 'php artisan cache:prune-stale-tags',
    'frequency' => 'daily',
    'time' => '02:00',
  ),
  1 => 
  array (
    'id' => 'sample-2',
    'order' => 2,
    'category' => '資料備份',
    'name' => '資料庫備份',
    'description' => '定期備份應用程式資料庫。',
    'locked' => true,
    'expression' => '0 3 * * *',
    'command' => 'php artisan backup:run',
    'frequency' => 'daily',
    'time' => '03:00',
  ),
  2 => 
  array (
    'id' => 'sample-3',
    'order' => 3,
    'category' => '報表',
    'name' => '寄送每日報表',
    'description' => '產生並寄送每日營運報表。',
    'locked' => false,
    'expression' => '0 8 * * *',
    'command' => 'php artisan report:daily',
    'frequency' => 'daily',
    'time' => '08:00',
  ),
  3 => 
  array (
    'id' => 'sample-4',
    'order' => 4,
    'category' => '系統維護',
    'name' => '清理過期工作',
    'description' => '清理過期的工作批次紀錄。',
    'locked' => false,
    'expression' => '0 4 * * 0',
    'command' => 'php artisan queue:prune-batches',
    'frequency' => 'weekly',
    'time' => '04:00',
    'weekday' => '0',
  ),
  4 => 
  array (
    'order' => 99,
    'category' => '測試',
    'name' => '參數測試',
    'locked' => false,
    'command' => 'php artisan about',
    'command_parameters' => 
    array (
      'only' => 'Environment',
    ),
    'times' => 
    array (
      0 => 
      array (
        'frequency' => 'daily',
        'time' => '09:30',
      ),
    ),
    'description' => '',
    'id' => 'ee9d89ea-978e-4c80-9c54-402333edfa91',
  ),
  5 => 
  array (
    'order' => 0,
    'category' => 'dd',
    'name' => 'dd',
    'description' => 'dd',
    'locked' => false,
    'command' => 'php artisan about',
    'command_parameters' => 
    array (
    ),
    'times' => 
    array (
      0 => 
      array (
        'frequency' => 'daily',
        'time' => '00:00',
      ),
    ),
    'id' => '0c64f209-6d6e-4bf0-910c-66c3e1bbe1c5',
  ),
  6 => 
  array (
    'order' => 0,
    'category' => 'ddd',
    'name' => 'ddd',
    'description' => 'ddd',
    'locked' => false,
    'command' => 'php artisan app:hahaha-cache-node-project-analysis',
    'command_parameters' => 
    array (
      'opt_with-tests' => '1',
      'opt_force' => '1',
    ),
    'times' => 
    array (
      0 => 
      array (
        'frequency' => 'daily',
        'time' => '00:00',
      ),
    ),
    'id' => '0947f52a-80ab-42fa-b599-1ea14ec51aab',
  ),
);
