    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
        <title>Функции</title>
    </head>

    <body>
        <div class="container my-5">
            <h1 class="mb-4 text-center">Калькулятор</h1>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="border p-4 rounded shadow-sm bg-light">

                        <form method="post" class="mb-3">
                            <div class="mb-3">
                                <label class="form-label">Число 1</label>
                                <input type="number" step="any" name="num1" class="form-control" placeholder="Введите первое число" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Число 2</label>
                                <input type="number" step="any" name="num2" class="form-control" placeholder="Введите второе число" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Действие (+, -, *, /)</label>
                                <input type="text" name="action" class="form-control" placeholder="Введите действие" required>
                            </div>
                            <button type="submit" class="btn btn-secondary w-100">Посчитать</button>
                        </form>

                        <?php
                        $message = '';
                        $isError = false;
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $num1 = floatval($_POST['num1']);
                            $num2 = floatval($_POST['num2']);
                            $action = trim($_POST['action']);

                            $allowedActions = ['+', '-', '*', '/'];

                            if (!in_array($action, $allowedActions)) {
                                $message = 'Ошибка: некорректная операция.';
                                $isError = true;
                            } else {
                                if ($action === '/' && $num2 == 0) {
                                    $message = 'Ошибка: деление на ноль недопустимо.';
                                    $isError = true;
                                } else {
                                    switch ($action) {
                                        case '+':
                                            $result = $num1 + $num2;
                                            break;
                                        case '-':
                                            $result = $num1 - $num2;
                                            break;
                                        case '*':
                                            $result = $num1 * $num2;
                                            break;
                                        case '/':
                                            $result = $num1 / $num2;
                                            break;
                                    }
                                    if (!$isError) {
                                        $message = "Пример: {$num1} {$action} {$num2}<br>Результат: {$result}";
                                    }
                                }
                            }
                        }

                        if ($message != '') {
                            $alertClass = $isError ? 'alert-danger' : 'alert-success';
                            echo "<div class='alert $alertClass' role='alert'>{$message}</div>";
                        }
                        ?>
                    </div>
                    <div class="my-4 d-flex justify-content-end">
                        <a href="/index.php" class="btn btn-secondary">Назад</a>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>