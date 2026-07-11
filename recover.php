<?php
$logPath = 'C:\Users\Laptop Source\.gemini\antigravity\brain\8b9d58e9-ed7b-43e5-935f-3331cdea59d2\.system_generated\logs\transcript_full.jsonl';
if (!file_exists($logPath)) {
    echo "Log file not found.";
    exit;
}

$lines = file($logPath);
foreach ($lines as $line) {
    $data = json_decode($line, true);
    if ($data && isset($data['tool_calls'])) {
        foreach ($data['tool_calls'] as $tool) {
            // Check tool results or tool calls
        }
    }
    if ($data && isset($data['content']) && strpos($data['content'], 'master.blade.php') !== false) {
        if (strpos($data['content'], 'File Path: `file:///c:/laragon/www/binhafiz/resources/views/admin/layouts/master.blade.php`') !== false) {
            echo "FOUND MASTER.BLADE.PHP IN CONTENT\n";
            file_put_contents('recovered_master.txt', $data['content']);
        }
    }
}
echo "Recovery search completed.";
