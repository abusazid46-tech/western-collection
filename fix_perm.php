<?php
function fixPerms($dir) {
    if (!is_dir($dir)) return;
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            @chmod($path, 0755);
            fixPerms($path);
        } else {
            @chmod($path, 0644);
        }
    }
}

$base = dirname(__DIR__);
fixPerms($base . '/app');
fixPerms($base . '/bootstrap');
fixPerms($base . '/database');
fixPerms($base . '/resources');
fixPerms($base . '/routes');
fixPerms($base . '/storage');
fixPerms(__DIR__);

@chmod($base . '/database', 0777);
@chmod($base . '/database/database.sqlite', 0666);
@chmod($base . '/storage', 0777);
@chmod($base . '/bootstrap/cache', 0777);

echo "PERMS_FIXED_SUCCESSFULLY";
@unlink(__FILE__);
