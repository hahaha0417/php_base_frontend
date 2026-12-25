<?php

// 命令目錄；執行仍須加入 SCHEDULE_ALLOWED_COMMANDS。
return array (
  'php artisan l_lib:apache:create_proxy_vhost' => 
  array (
    'description' => 'Append an Apache proxy VirtualHost block into the configured httpd-vhosts.conf file',
    'parameters' => 
    array (
      'opt_port' => 
      array (
        'option' => '--port',
        'label' => 'port',
        'description' => '指定 Listen 與 VirtualHost port',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_error_log' => 
      array (
        'option' => '--error_log',
        'label' => 'error_log',
        'description' => '指定 ErrorLog',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_custom_log' => 
      array (
        'option' => '--custom_log',
        'label' => 'custom_log',
        'description' => '指定 CustomLog',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_proxy_pass' => 
      array (
        'option' => '--proxy_pass',
        'label' => 'proxy_pass',
        'description' => '指定 ProxyPass URL',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_proxy_pass_reverse' => 
      array (
        'option' => '--proxy_pass_reverse',
        'label' => 'proxy_pass_reverse',
        'description' => '指定 ProxyPassReverse URL',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '1 強制覆寫既有 port，2 需要確認',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_vhosts_path' => 
      array (
        'option' => '--vhosts_path',
        'label' => 'vhosts_path',
        'description' => '指定 Apache vhosts 設定檔',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_server_name' => 
      array (
        'option' => '--server_name',
        'label' => 'server_name',
        'description' => '指定 ServerName',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:apache:create_vhost' => 
  array (
    'description' => 'Append an Apache VirtualHost block into the configured httpd-vhosts.conf file',
    'parameters' => 
    array (
      'opt_port' => 
      array (
        'option' => '--port',
        'label' => 'port',
        'description' => '指定 Listen 與 VirtualHost port',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_document_root' => 
      array (
        'option' => '--document_root',
        'label' => 'document_root',
        'description' => '指定 DocumentRoot',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_error_log' => 
      array (
        'option' => '--error_log',
        'label' => 'error_log',
        'description' => '指定 ErrorLog',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_custom_log' => 
      array (
        'option' => '--custom_log',
        'label' => 'custom_log',
        'description' => '指定 CustomLog',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_directory' => 
      array (
        'option' => '--directory',
        'label' => 'directory',
        'description' => '指定 Directory path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '1 強制覆寫既有 port，2 需要確認',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_vhosts_path' => 
      array (
        'option' => '--vhosts_path',
        'label' => 'vhosts_path',
        'description' => '指定 Apache vhosts 設定檔',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_server_admin' => 
      array (
        'option' => '--server_admin',
        'label' => 'server_admin',
        'description' => '指定 ServerAdmin',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_server_name' => 
      array (
        'option' => '--server_name',
        'label' => 'server_name',
        'description' => '指定 ServerName',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_server_alias' => 
      array (
        'option' => '--server_alias',
        'label' => 'server_alias',
        'description' => '指定 ServerAlias',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan app:hahaha-cache-ai-context' => 
  array (
    'description' => '為 AI 助手快取多份專案上下文檔案',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store AI context cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_with-tests' => 
      array (
        'option' => '--with-tests',
        'label' => 'with-tests',
        'description' => 'Generate tests.md only when it is explicitly needed',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:app:hahaha-cache-ai-context' => 
  array (
    'description' => '為 AI 助手快取多份專案上下文檔案',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store AI context cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_with-tests' => 
      array (
        'option' => '--with-tests',
        'label' => 'with-tests',
        'description' => 'Generate tests.md only when it is explicitly needed',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan app:hahaha-cache-code-summary' => 
  array (
    'description' => '為 AI 助手快取精簡程式碼摘要',
    'parameters' => 
    array (
      'opt_output' => 
      array (
        'option' => '--output',
        'label' => 'output',
        'description' => 'Output file path',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:app:hahaha-cache-code-summary' => 
  array (
    'description' => '為 AI 助手快取精簡程式碼摘要',
    'parameters' => 
    array (
      'opt_output' => 
      array (
        'option' => '--output',
        'label' => 'output',
        'description' => 'Output file path',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan app:hahaha-cache-project-structure' => 
  array (
    'description' => '為 AI 助手快取可讀的專案結構快照',
    'parameters' => 
    array (
      'opt_output' => 
      array (
        'option' => '--output',
        'label' => 'output',
        'description' => 'Output file path',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:app:hahaha-cache-project-structure' => 
  array (
    'description' => '為 AI 助手快取可讀的專案結構快照',
    'parameters' => 
    array (
      'opt_output' => 
      array (
        'option' => '--output',
        'label' => 'output',
        'description' => 'Output file path',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan app:hahaha-cache-node-project-analysis' => 
  array (
    'description' => '為 Node / Codex 產生精簡且可快取的 Laravel 專案分析摘要',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store Node / Codex analysis cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_with-tests' => 
      array (
        'option' => '--with-tests',
        'label' => 'with-tests',
        'description' => 'Include test file list in the analysis payload',
        'type' => 'boolean',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => 'Rebuild the cache even when the fingerprint is unchanged',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:app:hahaha-cache-node-project-analysis' => 
  array (
    'description' => '為 Node / Codex 產生精簡且可快取的 Laravel 專案分析摘要',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store Node / Codex analysis cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_with-tests' => 
      array (
        'option' => '--with-tests',
        'label' => 'with-tests',
        'description' => 'Include test file list in the analysis payload',
        'type' => 'boolean',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => 'Rebuild the cache even when the fingerprint is unchanged',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan app:hahaha-cache-work-target-analysis' => 
  array (
    'description' => '為 Codex 產生以需求定位為主的精簡工作目標分析摘要',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store work-target analysis cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => 'Rebuild the cache even when the fingerprint is unchanged',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:app:hahaha-cache-work-target-analysis' => 
  array (
    'description' => '為 Codex 產生以需求定位為主的精簡工作目標分析摘要',
    'parameters' => 
    array (
      'opt_output-dir' => 
      array (
        'option' => '--output-dir',
        'label' => 'output-dir',
        'description' => 'Directory used to store work-target analysis cache files',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => 'Rebuild the cache even when the fingerprint is unchanged',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:db:hahaha_command_db_table_enum_generate' => 
  array (
    'description' => '產生指定資料庫的資料表 enum 與資料表欄位 enum（PSR-4 結構）',
    'parameters' => 
    array (
      'opt_connection' => 
      array (
        'option' => '--connection',
        'label' => 'connection',
        'description' => '指定資料庫連線名稱',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_name' => 
      array (
        'option' => '--name',
        'label' => 'name',
        'description' => '指定輸出名稱（namespace / 檔名）',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_database' => 
      array (
        'option' => '--database',
        'label' => 'database',
        'description' => '指定資料庫名稱（schema）',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '覆蓋既有檔案',
        'type' => 'boolean',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:db:create_database' => 
  array (
    'description' => 'Create the configured database using the Laravel database configuration',
    'parameters' => 
    array (
      'opt_database' => 
      array (
        'option' => '--database',
        'label' => 'database',
        'description' => 'The database name to create',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_connection' => 
      array (
        'option' => '--connection',
        'label' => 'connection',
        'description' => 'The database connection name to use',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '1 forces creation, 2 requires confirmation when the database already exists',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:db:delete_database' => 
  array (
    'description' => 'Delete the configured database using the current Laravel database configuration',
    'parameters' => 
    array (
      'opt_database' => 
      array (
        'option' => '--database',
        'label' => 'database',
        'description' => 'The database name to delete',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_connection' => 
      array (
        'option' => '--connection',
        'label' => 'connection',
        'description' => 'The database connection name to use',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '1 forces deletion, 2 requires confirmation before deletion',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:db:rename_database' => 
  array (
    'description' => 'Rename the configured database for the selected Laravel database connection',
    'parameters' => 
    array (
      'opt_from_database' => 
      array (
        'option' => '--from_database',
        'label' => 'from_database',
        'description' => 'The source database name',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_to_database' => 
      array (
        'option' => '--to_database',
        'label' => 'to_database',
        'description' => 'The target database name',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_connection' => 
      array (
        'option' => '--connection',
        'label' => 'connection',
        'description' => 'The database connection name to use',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_force' => 
      array (
        'option' => '--force',
        'label' => 'force',
        'description' => '1 forces rename, 2 requires confirmation before renaming',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:git:clone' => 
  array (
    'description' => 'Clone the specified git repository into the target path',
    'parameters' => 
    array (
      'opt_url' => 
      array (
        'option' => '--url',
        'label' => 'url',
        'description' => 'The repository url to clone',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_path' => 
      array (
        'option' => '--path',
        'label' => 'path',
        'description' => 'The target path for the cloned repository',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:git:pull' => 
  array (
    'description' => 'Pull the specified git repository into the target path',
    'parameters' => 
    array (
      'opt_url' => 
      array (
        'option' => '--url',
        'label' => 'url',
        'description' => 'The repository url to pull',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_path' => 
      array (
        'option' => '--path',
        'label' => 'path',
        'description' => 'The target path for the repository',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:trello' => 
  array (
    'description' => 'Run Trello common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'board_get|board_dashboard_get|card_get|card_create|card_update|card_move|card_comment_add|card_image_add|card_archive',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_board-id' => 
      array (
        'option' => '--board-id',
        'label' => 'board-id',
        'description' => 'Trello board id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_card-id' => 
      array (
        'option' => '--card-id',
        'label' => 'card-id',
        'description' => 'Trello card id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_list-id' => 
      array (
        'option' => '--list-id',
        'label' => 'list-id',
        'description' => 'Trello list id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_comment' => 
      array (
        'option' => '--comment',
        'label' => 'comment',
        'description' => 'Comment text',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-path' => 
      array (
        'option' => '--file-path',
        'label' => 'file-path',
        'description' => 'Image file path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-name' => 
      array (
        'option' => '--file-name',
        'label' => 'file-name',
        'description' => 'Image file name override',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_content-type' => 
      array (
        'option' => '--content-type',
        'label' => 'content-type',
        'description' => 'Image content type',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:jira' => 
  array (
    'description' => 'Run Jira common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'project_get|issue_get|issues_search|issue_create|issue_update|issue_transition|issue_comment_add|issue_image_add|board_get|board_dashboard_get',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_project-key' => 
      array (
        'option' => '--project-key',
        'label' => 'project-key',
        'description' => 'Jira project key',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_issue-key' => 
      array (
        'option' => '--issue-key',
        'label' => 'issue-key',
        'description' => 'Jira issue key',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_board-id' => 
      array (
        'option' => '--board-id',
        'label' => 'board-id',
        'description' => 'Jira board id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_transition-id' => 
      array (
        'option' => '--transition-id',
        'label' => 'transition-id',
        'description' => 'Jira transition id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_comment' => 
      array (
        'option' => '--comment',
        'label' => 'comment',
        'description' => 'Comment text',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-path' => 
      array (
        'option' => '--file-path',
        'label' => 'file-path',
        'description' => 'Image file path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-name' => 
      array (
        'option' => '--file-name',
        'label' => 'file-name',
        'description' => 'Image file name override',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_content-type' => 
      array (
        'option' => '--content-type',
        'label' => 'content-type',
        'description' => 'Image content type',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:github' => 
  array (
    'description' => 'Run GitHub common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'repo_get|repo_dashboard_get|issue_get|issue_create|issue_update|issue_comment_add|content_get|image_create_or_update',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_owner' => 
      array (
        'option' => '--owner',
        'label' => 'owner',
        'description' => 'GitHub repo owner',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_repo' => 
      array (
        'option' => '--repo',
        'label' => 'repo',
        'description' => 'GitHub repo name',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_issue-number' => 
      array (
        'option' => '--issue-number',
        'label' => 'issue-number',
        'description' => 'GitHub issue number',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_path' => 
      array (
        'option' => '--path',
        'label' => 'path',
        'description' => 'GitHub content path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_message' => 
      array (
        'option' => '--message',
        'label' => 'message',
        'description' => 'Commit or comment text',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_sha' => 
      array (
        'option' => '--sha',
        'label' => 'sha',
        'description' => 'Existing file sha',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-path' => 
      array (
        'option' => '--file-path',
        'label' => 'file-path',
        'description' => 'Image file path',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:outlook' => 
  array (
    'description' => 'Run Outlook common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'mail_folders_get|messages_get|message_get|message_update|draft_create|message_send|message_image_add|inbox_dashboard_get',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_user-id' => 
      array (
        'option' => '--user-id',
        'label' => 'user-id',
        'description' => 'Outlook user id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_message-id' => 
      array (
        'option' => '--message-id',
        'label' => 'message-id',
        'description' => 'Outlook message id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-path' => 
      array (
        'option' => '--file-path',
        'label' => 'file-path',
        'description' => 'Image file path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-name' => 
      array (
        'option' => '--file-name',
        'label' => 'file-name',
        'description' => 'Image file name override',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_content-type' => 
      array (
        'option' => '--content-type',
        'label' => 'content-type',
        'description' => 'Image content type',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:gmail' => 
  array (
    'description' => 'Run Gmail common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'labels_get|messages_get|message_get|message_modify|draft_create|message_send|thread_get|image_message_send|inbox_dashboard_get',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_user-id' => 
      array (
        'option' => '--user-id',
        'label' => 'user-id',
        'description' => 'Gmail user id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_message-id' => 
      array (
        'option' => '--message-id',
        'label' => 'message-id',
        'description' => 'Gmail message id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_thread-id' => 
      array (
        'option' => '--thread-id',
        'label' => 'thread-id',
        'description' => 'Gmail thread id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_to-email' => 
      array (
        'option' => '--to-email',
        'label' => 'to-email',
        'description' => 'Mail target email',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_subject' => 
      array (
        'option' => '--subject',
        'label' => 'subject',
        'description' => 'Mail subject',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_text-body' => 
      array (
        'option' => '--text-body',
        'label' => 'text-body',
        'description' => 'Mail text body',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-path' => 
      array (
        'option' => '--file-path',
        'label' => 'file-path',
        'description' => 'Image file path',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_file-name' => 
      array (
        'option' => '--file-name',
        'label' => 'file-name',
        'description' => 'Image file name override',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_content-type' => 
      array (
        'option' => '--content-type',
        'label' => 'content-type',
        'description' => 'Image content type',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan l_lib:agents:skills:line' => 
  array (
    'description' => 'Run LINE common read/write actions through the Laravel service layer',
    'parameters' => 
    array (
      'opt_action' => 
      array (
        'option' => '--action',
        'label' => 'action',
        'description' => 'bot_info_get|group_summary_get|rich_menus_get|dashboard_get|text_message_push|image_message_push|flex_card_message_push|rich_menu_create',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_group-id' => 
      array (
        'option' => '--group-id',
        'label' => 'group-id',
        'description' => 'LINE group id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_to-id' => 
      array (
        'option' => '--to-id',
        'label' => 'to-id',
        'description' => 'LINE user or group target id',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_text' => 
      array (
        'option' => '--text',
        'label' => 'text',
        'description' => 'Message text',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_alt-text' => 
      array (
        'option' => '--alt-text',
        'label' => 'alt-text',
        'description' => 'Flex message alt text',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_original-content-url' => 
      array (
        'option' => '--original-content-url',
        'label' => 'original-content-url',
        'description' => 'LINE image original url',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_preview-image-url' => 
      array (
        'option' => '--preview-image-url',
        'label' => 'preview-image-url',
        'description' => 'LINE image preview url',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_query' => 
      array (
        'option' => '--query',
        'label' => 'query',
        'description' => 'JSON query parameters',
        'type' => 'string',
        'max' => 2000,
      ),
      'opt_payload' => 
      array (
        'option' => '--payload',
        'label' => 'payload',
        'description' => 'JSON payload',
        'type' => 'string',
        'max' => 2000,
      ),
    ),
    'unsupported' => 
    array (
    ),
  ),
  'php artisan inspire' => 
  array (
    'description' => 'Display an inspiring quote',
    'parameters' => 
    array (
    ),
    'unsupported' => 
    array (
    ),
  ),
);
