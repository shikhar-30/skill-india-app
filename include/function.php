<?php
// Remove leading zeros from date strings
function strip_zeros_from_date($marked_string = "") {
    return str_replace('*0', '', $marked_string);
}

// Redirect to a specified location using HTTP headers
function redirect_to($location = NULL) {
    if ($location != NULL) {
        header("Location: {$location}");
        exit;
    }
}

// Redirect using JavaScript
function redirect($location = NULL) {
    if ($location != NULL) {
        echo "<script>window.location='{$location}';</script>";
    } else {
        echo 'Error: No location provided.';
    }
}

// Format an output message
function output_message($message = "") {
    return !empty($message) ? "<p class=\"message\">{$message}</p>" : "";
}

// Convert datetime to a human-readable format
function date_toText($datetime = "") {
    $nicetime = strtotime($datetime);
    return strftime("%B %d, %Y at %I:%M %p", $nicetime);
}

// Autoload classes dynamically
spl_autoload_register(function ($class_name) {
    $class_name = strtolower($class_name);
    $path = LIB_PATH . DS . "{$class_name}.php";

    if (file_exists($path)) {
        require_once($path);
    } else {
        die("Error: The file {$class_name}.php could not be found.");
    }
});

// Get the current page name (public)
function currentpage_public() {
    $this_page = $_SERVER['SCRIPT_NAME']; // Example: /path/to/file.php
    $bits = explode('/', $this_page);
    return end($bits); // Returns file.php
}

// Get the current page name (admin)
function currentpage_admin() {
    $this_page = $_SERVER['SCRIPT_NAME']; // Example: /admin/path/to/file.php
    $bits = explode('/', $this_page);

    return isset($bits[4]) ? $bits[4] : end($bits); // Avoids out-of-bounds error
}

// Get the current page name from URL
function curPageName() {
    return substr($_SERVER['REQUEST_URI'], 21, strrpos($_SERVER['REQUEST_URI'], '/') - 24);
}

// Format a date according to a specified format
function dateFormat($date = "", $format = "") {
    return date_format(date_create($date), $format);
}
?>
