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

//Implement the GET method to retrieve the data from the JSON file
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Call the readData function to get the data from the JSON file
    $data = readData($file);

    // Check if the data is null (indicating an error in reading or decoding)
    if ($data === null) {

        // Return a 500 Internal Server Error response with an error message
        http_response_code(500);
        echo json_encode(["error" => "Failed to read or decode JSON data."]);
        exit;

    }

    // Return a 200 OK response with the retrieved data in JSON format
    http_response_code(200);
    echo json_encode($data);

} else {

    // If the request method is not GET, return a 405 Method Not Allowed response
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed. Use GET."]);

}
