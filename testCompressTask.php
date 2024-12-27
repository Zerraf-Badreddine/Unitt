<?php
require 'vendor/autoload.php'; // Ensure the autoloader is included

use Ilovepdf\CompressTask;

try {
    // Create a new instance of CompressTask
    $myTask = new CompressTask(
        "project_public_189deb4852310f729609a636063725d8_hHB83d8dfb7482a96bf6fcac3cb25e6c22d3e", 
        "secret_key_067bb2ce5883b1103699ece7c33c4eff_kiUX9325067462368d7e67b89257e78297d41"
    );

    // Add a file to the task
    $file = $myTask->addFile('./public/UniHub/test_files/Logic chap1 part3.pdf');

    // Process the task
    $myTask->execute();

    // Define the download path (ensure this is a valid path and writable)
    $downloadPath = './public/UniHub/'; // Modify this path as needed

    // Download the compressed file to the specified path
    $myTask->download($downloadPath);

    echo "File compressed and downloaded successfully to: " . $downloadPath;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
