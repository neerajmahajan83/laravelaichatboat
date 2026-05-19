<?php
if (!class_exists('ZipArchive')) {
    echo "PHP Zip extension is not installed or enabled.\n";
    echo "Install the extension and enable it in your PHP configuration.\n";
    exit(1);
}

$zip = new ZipArchive;
$zipFile = './bootstrap.zip'; // Path to your ZIP file
$extractTo = './my-assignment/'; // Destination folder

if (!file_exists($zipFile)) {
    echo "ZIP file not found: $zipFile\n";
    exit(1);
}

// Create the destination directory if it doesn't exist
if (!is_dir($extractTo)) {
    mkdir($extractTo, 0755, true);
}

// Open and extract the archive
if ($zip->open($zipFile) === TRUE) {
    $zip->extractTo($extractTo);
    $zip->close();
    echo "Files extracted successfully to $extractTo";
} else {
    echo "Failed to open $zipFile";
}
?>
