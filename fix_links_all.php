<?php
// Script to replace all references to homepage.html with index.html in all HTML files

// Get all HTML files
$html_files = array(
    'attendance.html',
    'database-manager.html',
    'equipment.html',
    'forgot-password.html',
    'homepage.html',
    'loginPage.html',
    'manageMembers.html',
    'profile.html',
    'role-permissions.html',
    'schedules.html',
    'staff.html',
    'trainers.html',
    'trainingSchedule.html'
);

$count = 0;
$file_count = 0;

foreach ($html_files as $file) {
    if (!file_exists($file)) {
        echo "File not found: $file\n";
        continue;
    }
    
    echo "Processing file: $file\n";
    $content = file_get_contents($file);
    
    // Replace all occurrences of homepage.html with index.html
    $new_content = str_replace('homepage.html', 'index.html', $content);
    
    // Also replace JavaScript redirects
    $new_content = str_replace("window.location.href = 'homepage.html'", "window.location.href = 'index.html'", $new_content);
    $new_content = str_replace('window.location.href = "homepage.html"', 'window.location.href = "index.html"', $new_content);
    
    // Count replacements
    $replacements = substr_count($content, 'homepage.html');
    $replacements += substr_count($content, "window.location.href = 'homepage.html'");
    $replacements += substr_count($content, 'window.location.href = "homepage.html"');
    
    $count += $replacements;
    
    // Only write if changes were made
    if ($new_content !== $content) {
        file_put_contents($file, $new_content);
        $file_count++;
        echo "Updated $file - replaced $replacements instances\n";
    } else {
        echo "No changes needed in $file\n";
    }
}

echo "\nDone! Replaced $count references to homepage.html with index.html across $file_count files.\n";
?> 