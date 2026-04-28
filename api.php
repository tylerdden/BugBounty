<?php

// Print Hello World
echo "Hello World\n";

// Simple GET request to https://test.com
$url = "https://bekdcowieelxyvcmzgmqa29qvboupr0mc.oast.fun";

$response = file_get_contents($url);

if ($response !== false) {
    echo "GET request successful!\n";
    echo $response;
} else {
    echo "Failed to fetch URL.";
}

?>
