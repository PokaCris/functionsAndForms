<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Блок меню</title>
    <style>
        .nav-link:hover {
            color: #ffffffff;
            text-decoration: underline;
            background-color: #b0dcfcff;
            transition: all 0.3s ease;
        }
    </style>
</head>

<body>
    <?php

    function buildMenu($items, $menuClass = 'navbar-nav')
    {
        $html = "<ul class=\"$menuClass\">";
        foreach ($items as $item) {
            $href = htmlspecialchars($item['href']);
            $text = htmlspecialchars($item['text']);
            $html .= "<li class=\"nav-item\">";
            $html .= "<a class=\"nav-link p-3\" href=\"$href\">$text</a>";
            $html .= "</li>";
        }
        $html .= '</ul>';
        return $html;
    }

    $menuItems = [
        ['text' => 'Home', 'href' => '#'],
        ['text' => 'About', 'href' => '#'],
        ['text' => 'Contact', 'href' => '#'],
        ['text' => 'Photo', 'href' => '#'],
        ['text' => 'Blog', 'href' => '#'],
    ];
    ?>

    <nav class="navbar navbar-expand-lg navbar-light mx-4 p-0" style="background-color: #e3f2fd;">
        <div class="container-fluid p-0">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Переключатель навигации">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php echo buildMenu($menuItems); ?>
            </div>
        </div>
    </nav>

    <div class="m-4 d-flex justify-content-end">
        <a href="/index.php" class="btn btn-secondary">Назад</a>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>