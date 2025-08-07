<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputTemp = floatval($_POST["inputTemp"]); // floatval is used to convert the string value into the float value.
    $fromUnit = $_POST["fromUnit"];
    $toUnit = $_POST["toUnit"];

    // Convert the given temp to Celsius
    switch ($fromUnit) {
        case "celsius":
            $celsius = $inputTemp;
            break;
        case "fahrenheit":
            $celsius = ($inputTemp - 32) * (5 / 9);
            break;
        case "kelvin":
            $celsius = $inputTemp - 273.15;
            break;
    }

    //  Convert  the given temp (from Celsius ) to target
    switch ($toUnit) {
        case "celsius":
            $converted = $celsius;
            break;
        case "fahrenheit":
            $converted = ($celsius * 9 / 5) + 32;
            break;
        case "kelvin":
            $converted = $celsius + 273.15;
            break;
    }

    // Display  the  result
    echo "<div class='result'>Converted Temperature: " . round($converted, 2) . " " . ucfirst($toUnit) . "</div>";
}
