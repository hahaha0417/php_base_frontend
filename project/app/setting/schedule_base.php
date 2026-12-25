<?php

return array (
  0 => 
  array (
    'order' => 1,
    'category' => '系統維護',
    'name' => '清理過期資料',
    'description' => '清除已過期的暫存資料。',
    'locked' => false,
    'enabled' => true,
    'command' => 'php artisan cache:prune-stale-tags',
    'times' => 
    array (
      0 => 
      array (
        'frequency' => 'minutes',
        'interval' => '3',
      ),
    ),
    'command_parameters' => 
    array (
    ),
    'id' => 'sample-1',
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
    'order' => 4,
    'category' => '系統維護',
    'name' => '清理過期工作',
    'description' => '清理過期的工作批次紀錄。',
    'locked' => false,
    'enabled' => true,
    'command' => 'php artisan queue:prune-batches',
    'times' => 
    array (
      0 => 
      array (
        'frequency' => 'minutes',
        'interval' => '2',
      ),
    ),
    'command_parameters' => 
    array (
    ),
    'id' => 'sample-4',
  ),
);
