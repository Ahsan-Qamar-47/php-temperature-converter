<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title> Temperature Converter</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="converter-container">
    <h2>Temperature Converter</h2>
    <form method="POST" action="">
      <label for="input-temp">Enter the temperature:</label>
      <input type="number" step="any" name="inputTemp" id="input-temp" required>

      <label for="from-unit">From:</label>
      <select name="fromUnit" id="from-unit">
        <option value="celsius">Celsius (°C)</option>
        <option value="fahrenheit">Fahrenheit (°F)</option>
        <option value="kelvin">Kelvin (K)</option>
      </select>

      <label for="to-unit">To:</label>
      <select name="toUnit" id="to-unit">
        <option value="celsius">Celsius (°C)</option>
        <option value="fahrenheit">Fahrenheit (°F)</option>
        <option value="kelvin">Kelvin (K)</option>
      </select>

      <button type="submit" class="convert-button">Convert</button>
    </form>
    <?php
    include("convert.php");
    ?>

  </div>
</body>

</html>