<?php

// Set the content type to JSON
header('Content-Type: application/json');

// Specify the path to the JSON file
$file = "moodle_security.json";

// Read the JSON data from the file
function readData($file)
{
    // Check if the file exists
    if (!file_exists($file)) {
        return [];
    }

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

// Write the JSON data to the file
function writeData($file, $data)
{
    // Open the file for writing and save the updated data back to the file
    $handle = fopen($file, "w");

    // Write the updated data to the file in JSON format with pretty print
    fwrite(
        $handle,
        json_encode($data, JSON_PRETTY_PRINT)
    );

    // Close the file handle after writing
    fclose($handle);
}

// Implement the GET method to retrieve the data from the JSON file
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
    exit;
}

// Implement the POST method to write data to the JSON file
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Read the input data from the request body and decode it from JSON to a PHP array
    $input = $_POST;

    // If JSON is sent instead of form data, read from php://input
    if (empty($input)) {
        $input = json_decode(file_get_contents("php://input"), true);
    }

    // Validate the input data to ensure required fields are present and not empty
    if (
        !isset($input['id']) || trim($input['id']) === "" ||
        !isset($input['status']) || trim($input['status']) === "" ||
        !isset($input['ram_capacity']) || trim((string)$input['ram_capacity']) === ""
    ) {

        // If any required field is missing or empty, return a JSON response indicating invalid data
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid data"
        ]);
        exit;
    }

    // Read the existing data from the JSON file
    $data = readData($file);

    // Check if the data is null
    if ($data === null) {
        $data = [];
    }

    // Check if the ID already exists in the data
    foreach ($data as $record) {

        // If the ID already exists, return a JSON response indicating that the ID is already present
        if ($record['id'] == $input['id']) {
            http_response_code(409);
            echo json_encode([
                "success" => false,
                "message" => "ID already exists"
            ]);
            exit;
        }
    }

    // Append the new input data to the existing data array
    $data[] = [
        "id" => $input['id'],
        "status" => $input['status'],
        "ram_capacity" => (int)$input['ram_capacity']
    ];

    // Save the updated data
    writeData($file, $data);

    // Return a JSON response indicating that the record was added successfully
    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Record added successfully"
    ]);
    exit;
}

// If the request method is not GET or POST, return a 405 Method Not Allowed response
else {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed. Use GET or POST."
    ]);
    exit;
}
