<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Шахматы</title>
</head>

<body>
    <div class="container m-4">

        <?php
        $inputRow = 4;
        $inputCol = 5;

        function drawChessCell($row, $col, $hasKnight)
        {
            $isBlack = ($row + $col) % 2 == 0;
            $bgColor = $isBlack ? '#000000ff' : '#fffff3ff';

            echo "<td style='width:50px; height:50px; background-color: $bgColor; text-align: center; vertical-align: middle;'>";

            if ($hasKnight) {
                echo '<img src="/img/knight.png" width="50" height="50" alt="Конь" />';
            }

            echo "</td>";
        }

        echo "<table cellspacing='0' cellpadding='0' border='1'>";

        for ($row = 1; $row <= 8; $row++) {
            echo "<tr>";
            for ($col = 1; $col <= 8; $col++) {
                if ($row == $inputRow && $col == $inputCol) {
                    drawChessCell($row, $col, true);
                } else {
                    drawChessCell($row, $col, false);
                }
            }
            echo "</tr>";
        }
        echo "</table>";

        ?>
    </div>

    <div class="m-4 d-flex justify-content-end">
        <a href="/index.php" class="btn btn-secondary">Назад</a>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>