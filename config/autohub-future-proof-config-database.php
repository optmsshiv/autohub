<?php
// SWAP DB HERE ONLY: driver = 'mysql' today, 'pgsql' tomorrow
return [
  'driver' => getenv('DB_DRIVER') ?: 'mysql', // mysql | pgsql | sqlite
  'host' => 'localhost',
  'database' => 'youruser_autohub',
  'username' => 'youruser_autohub',
  'password' => 'YOUR_DB_PASSWORD',
  'charset' => 'utf8mb4',
];
?>