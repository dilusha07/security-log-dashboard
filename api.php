<?php

// Set the content type to JSON
header('Content-Type: application/json');

// Specify the path to the JSON file
$file = "moodle_security.json";

// Read the JSON data from the file
function readData($file)
{

    // Open the file for reading
    $handle = fopen($file, "r");

    // Initialize an empty string to hold the file content
    $content = "";

    // Read the file content line by line
    while (!feof($handle)) {

        // Append each line to the content string
        $content .= fgets($handle);

    }

    // Close the file handle
    fclose($handle);

    // Decode the JSON content into a PHP array and return it
    return json_decode($content, true);

}
