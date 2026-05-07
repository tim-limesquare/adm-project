<?php
// remove-comments.php
// Usage: php remove-comments.php
set_time_limit(0);
$root = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
$root = realpath($root) . DIRECTORY_SEPARATOR;
$backupDir = $root . 'backup_comments_' . date('Ymd_His') . DIRECTORY_SEPARATOR;
$extensions = ['php','html','htm','css','js'];

function ensure_dir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

ensure_dir($backupDir);

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$files = [];
foreach ($it as $file) {
    if (!$file->isFile()) continue;
    $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
    if (in_array($ext, $GLOBALS['extensions'])) {
        // skip backup dir itself
        $filePath = $file->getRealPath();
        if (strpos($filePath, $backupDir) === 0) continue;
        $files[] = $filePath;
    }
}

echo "Found " . count($files) . " files to process.\n";

foreach ($files as $path) {
    $rel = substr($path, strlen($root));
    $bakPath = $backupDir . $rel;
    $bakDir = dirname($bakPath);
    ensure_dir($bakDir);
    copy($path, $bakPath);
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $content = file_get_contents($path);
    $new = $content;
    if ($ext === 'php') {
        // Use token_get_all to remove PHP comments
        $tokens = token_get_all($content);
        $result = '';
        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                    // skip
                    continue;
                }
                $result .= $token[1];
            } else {
                $result .= $token;
            }
        }
        // Remove HTML comments from inline HTML
        $result = preg_replace('/<!--.*?-->/s', '', $result);
        $new = $result;
    } elseif (in_array($ext, ['html','htm'])) {
        // Remove HTML comments
        $new = preg_replace('/<!--.*?-->/s', '', $content);
    } elseif (in_array($ext, ['css','js'])) {
        // Remove block comments
        $new = preg_replace('/\/\*.*?\*\//s', '', $new);
        // Remove line comments '//' but not 'http://' or 'https://'
        $new = preg_replace('/(?<!:|\\|\")\/\/.*$/m', '', $new);
        // Also remove lines that start with # (less common)
        $new = preg_replace('/^\s*#.*$/m', '', $new);
    }
    if ($new !== $content) {
        file_put_contents($path, $new);
        echo "Updated: $rel\n";
    }
}

echo "Done. Backups stored in: $backupDir\n";
