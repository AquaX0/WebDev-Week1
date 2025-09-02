<?php
// Get the current dir
$current_dir = __DIR__;
echo "Current directory: $current_dir\n";

// Define file path
$filePath = __DIR__ . '/posts/first.txt';

// Check if file exists
if (file_exists($filePath)) {
    echo "File exists: $filePath\n";
    
    // Read file content into one variable
    $post = file_get_contents($filePath);
    echo "File content:\n$post\n";
} else {
    echo "File does not exist: $filePath\n";
}

// ---------------- File read ----------------
$testFile = __DIR__ . "/test.txt";

if (file_exists($testFile)) {
    $file = fopen($testFile, "r");

    // Output lines until EOF is reached
    while (!feof($file)) {
        $line = fgets($file);
        echo $line . "<br>";
    }
    fclose($file);
} else {
    echo "No test.txt file found.\n";
}

// ---------------- File write (CSV) ----------------
$file = fopen(__DIR__ . '/export.csv', 'a');

// Correct structure: array of associative arrays
$data = [
    ['name' => 'Mike', 'age' => 45],
    ['name' => 'Anna', 'age' => 30]
];

// Write CSV header (only once if file is empty)
if (ftell($file) === 0) {
    fputcsv($file, array_keys($data[0]));
}

// Write rows
foreach ($data as $row) {
    fputcsv($file, $row);
}

fclose($file);
echo "CSV export complete.\n";
?>
