    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
        <title>Элемент</title>
    </head>

    <body>
        <div class="container my-5">
            <?php
            function createStyleElement($tag, $class = '', $styles = [], $num)
            {
                $styleString = '';
                foreach ($styles as $key => $value) {
                    $styleString .= "{$key}: {$value}; ";
                }

                echo "<{$tag}";

                if (!empty($class)) {
                    echo " class=\"{$class}\"";
                }

                if (!empty($styleString)) {
                    echo " style=\"{$styleString}\"";
                }

                echo ">element{$num}</{$tag}>";
            }

            createStyleElement('h3', 'my-class', [
                'color' => 'yellow',
                'margin' => '20px',
                'background-color' => 'red'
            ], 1);

            createStyleElement('h2', 'my-class', [
                'color' => 'blue',
                'padding' => '20px',
                'background-color' => 'green'
            ], 2);
            
            ?>
            <div class="my-4 d-flex justify-content-end">
                <a href="/index.php" class="btn btn-secondary">Назад</a>
            </div>
        </div>
    </body>

    </html>