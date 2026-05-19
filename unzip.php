<?php
$zip = new ZipArchive;
$zipFile = 'boot.zip'; // Path to your ZIP file
$extractTo = './my-assignment/'; // Destination folder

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
