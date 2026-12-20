<?php
$search = "function format_sla_duration()";
$dir = $_SERVER['DOCUMENT_ROOT'];

$found = [];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
foreach ($rii as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
        $content = @file_get_contents($file->getPathname());
        if ($content !== false && strpos($content, $search) !== false) {
            $found[] = $file->getPathname();
        }
    }
}
echo "<pre>";
print_r($found);
echo "</pre>";
?>
