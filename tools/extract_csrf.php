<?php

/**
 * Usage:
 *   php tools/extract_csrf.php path/to/login.html
 *
 * Prints the CSRF token value used by Laravel Breeze login/register forms.
 */

if ($argc < 2) {
    fwrite(STDERR, "Usage: php tools/extract_csrf.php <html-file>\n");
    exit(2);
}

$file = $argv[1];
if (!is_file($file)) {
    fwrite(STDERR, "File not found: {$file}\n");
    exit(2);
}

$html = file_get_contents($file);
if ($html === false) {
    fwrite(STDERR, "Failed to read: {$file}\n");
    exit(2);
}

// Prefer HTML parsing (more robust across whitespace/attribute ordering).
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$loaded = $dom->loadHTML($html);
libxml_clear_errors();

if ($loaded) {
    foreach ($dom->getElementsByTagName('input') as $input) {
        if ($input->getAttribute('name') === '_token') {
            $value = $input->getAttribute('value');
            if ($value !== '') {
                echo $value;
                exit(0);
            }
        }
    }
}

// Fallback to simple substring search.
$needle = 'name="_token" value="';
$p = strpos($html, $needle);
if ($p !== false) {
    $start = $p + strlen($needle);
    $end = strpos($html, '"', $start);
    if ($end !== false && $end > $start) {
        echo substr($html, $start, $end - $start);
        exit(0);
    }
}

fwrite(STDERR, "CSRF token not found in HTML.\n");
exit(1);


