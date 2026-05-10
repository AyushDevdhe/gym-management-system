<?php
// Script to replace all references to homepage.html with index.html in all HTML files

// Directory to search
$directory = __DIR__;
echo "Searching in directory: " . $directory . "\n";

// Get all HTML files in the current directory and subdirectories
$html_files = glob($directory . '/*.html');
$subdirectory_html_files = glob($directory . '/*/*.html');
$all_html_files = array_merge($html_files, $subdirectory_html_files);

echo "Found " . count($all_html_files) . " HTML files\n";

$count = 0;
$file_count = 0;

foreach ($all_html_files as $file) {
    echo "Processing: $file\n";
    $content = file_get_contents($file);
    $original_content = $content;
    
    // Replace all occurrences of homepage.html with index.html
    $content = str_replace('homepage.html', 'index.html', $content);
    
    // Count replacements made
    $replacements = substr_count($original_content, 'homepage.html');
    $count += $replacements;
    
    // Only write back if changes were made
    if ($content !== $original_content) {
        file_put_contents($file, $content);
        $file_count++;
        echo "Updated $file - replaced $replacements instances\n";
    } else {
        echo "No replacements needed in $file\n";
    }
}

echo "\nDone! Replaced $count occurrences of 'homepage.html' with 'index.html' in $file_count files.\n";
?> 