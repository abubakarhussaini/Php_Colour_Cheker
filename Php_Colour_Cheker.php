<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Favourite Colour Checker</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
      text-align: center;
    }
    input, button {
      width: 80%;
      padding: 8px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    button {
      background-color: #007BFF;
      color: white;
      cursor: pointer;
    }
    button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Favourite Colour Checker 🎨</h2>

    <form method="post">
      <input type="text" name="colour" placeholder="Enter your favourite colour" required><br>
      <button type="submit">Check</button>
    </form>

    <?php
      if ($_SERVER["REQUEST_METHOD"] === "POST") {
          $colour = strtolower(trim($_POST["colour"]));

          if ($colour == "red") {
              echo "<h3 style='color:red;'>🚦 Stop</h3>";
          } elseif ($colour == "green") {
              echo "<h3 style='color:green;'> Go</h3>";
          } else {
              echo "<h3 style='color:gray;'>❓ Unknown Colour</h3>";
          }
      }
    ?>
  </div>
</body>
</html>
