<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Случайный цвет</title>
</head>

<body>

    <?php
    function getRandomColor()
    {
        $r = dechex(rand(0, 255));
        $g = dechex(rand(0, 255));
        $b = dechex(rand(0, 255));

        if (strlen($r) == 1) $r = '0' . $r;
        if (strlen($g) == 1) $g = '0' . $g;
        if (strlen($b) == 1) $b = '0' . $b;
        return "#" . $r . $g . $b;
    }

    $color = getRandomColor();
    ?>

    <div class="m-5 border" style="width: 150px; height: 150px; background-color: <?php echo $color; ?>;"></div>

    <div class="m-4 d-flex justify-content-end">
        <a href="/index.php" class="btn btn-secondary">Назад</a>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>