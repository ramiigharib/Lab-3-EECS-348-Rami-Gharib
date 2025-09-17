<?php
$n = null;
if (isset($_GET['n'])) {
  $n = (int) $_GET['n'];
  if ($n < 1) $n = 1;
  if ($n > 50) $n = 50;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Practice 4 - Multiplication Table</title>
  <style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 4px 8px; text-align: right; }
    th { background-color: #eee; }
  </style>
</head>
<body>
  <h1>Practice 4 - Multiplication Table</h1>
  <form method="get" action="practice4.php">
    <label>Enter a number (1–50):
      <input type="number" name="n" min="1" max="50" required>
    </label>
    <button type="submit">Generate</button>
  </form>
  <?php if ($n !== null): ?>
    <h2>Table 1..<?php echo $n; ?></h2>
    <table>
      <tr>
        <th>&times;</th>
        <?php for ($j = 1; $j <= $n; $j++) { echo "<th>$j</th>"; } ?>
      </tr>
      <?php
      for ($i = 1; $i <= $n; $i++) {
        echo "<tr>";
        echo "<th>$i</th>";
        for ($j = 1; $j <= $n; $j++) {
          echo "<td>" . ($i * $j) . "</td>";
        }
        echo "</tr>";
      }
      ?>
    </table>
  <?php endif; ?>
  <p><a href="index.html">Back to lab index</a></p>
</body>
</html>