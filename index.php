<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа А-2 | Жидкова А.А. | 241-351 | Вариант 4</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="fotos/logo-university.png" alt="Логотип университета" class="logo-img">
                    <span class="logo-text">Московский Политех</span>
                </div>
                <div class="student-info">
                    <h1>Жидкова Алиса Алексеевна</h1>
                    <p>Группа: 241-351 | Лабораторная работа № А-2 | Вариант 4</p>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <?php
            ini_set('display_errors', 1);
            error_reporting(E_ALL);
            
            //переменные
            $x = -10;                  // начальное значение аргумента
            $encounting = 100;         // количество вычисляемых значений
            $step = 0.5;               // шаг
            $type = 'E';               // верстка
            $min_value = -50;          // минимальное значение для остановки
            $max_value = 50;           

            //описание функции
            $function_description = "
            <div class='function-card'>
                <h2>Табулируемая функция (вариант 4)</h2>
                <div class='function-formula'>
                    f(x) = 
                    <div class='cases'>
                        <div class='case'><span class='condition'>x ≤ 10</span> <span class='formula'>(5 - x) / (1 - x/5)</span></div>
                        <div class='case'><span class='condition'>10 < x < 20</span> <span class='formula'>x²/4 + 7</span></div>
                        <div class='case'><span class='condition'>x ≥ 20</span> <span class='formula'>2x - 21</span></div>
                    </div>
                </div>
                <p class='function-note'>* при x = 5 возникает деление на ноль → выводится 'error'</p>
            </div>
            ";

            //для вывода
            $values = [];
            $output = '';

            //открывающие теги в зависимости от типа вёрстки
            switch ($type) {
                case 'B': $output .= '<ul class="styled-list">'; break;
                case 'C': $output .= '<ol class="styled-list">'; break;
                case 'D': $output .= '<table class="results-table"><tr><th>№</th><th>x</th><th>f(x)</th></tr>'; break;
                case 'E': $output .= '<div class="blocks-container">'; break;
            }

            for ($i = 0, $current_x = $x; $i < $encounting; $i++, $current_x += $step) {
                // вычисление
                if ($current_x <= 10) {
                    if (abs(1 - $current_x / 5) < 1e-9) {
                        $f = 'error';
                    } else {
                        $f = (5 - $current_x) / (1 - $current_x / 5);
                    }
                } elseif ($current_x < 20) {
                    $f = $current_x * $current_x / 4 + 7;
                } else {
                    $f = 2 * $current_x - 21;
                }

                // округление и сбор статистики
                if (is_numeric($f)) {
                    $f_rounded = round($f, 3);
                    $values[] = $f_rounded;
                } else {
                    $f_rounded = $f;
                }

                // Проверка остановки
                if (is_numeric($f_rounded) && ($f_rounded >= $max_value || $f_rounded < $min_value)) {
                    break;
                }

                // вывод согласно типу
                switch ($type) {
                    case 'A': 
                        $output .= "<div class='text-line'>f($current_x) = $f_rounded</div>"; 
                        break;
                    case 'B': 
                        $output .= "<li>f($current_x) = $f_rounded</li>"; 
                        break;
                    case 'C': 
                        $output .= "<li>f($current_x) = $f_rounded</li>"; 
                        break;
                    case 'D': 
                        $output .= "<tr><td>" . ($i + 1) . "</td><td>$current_x</td><td>$f_rounded</td></tr>"; 
                        break;
                    case 'E': 
                        $output .= "<div class='result-block'>f($current_x) = $f_rounded</div>"; 
                        break;
                }
            }

            switch ($type) {
                case 'B': $output .= '</ul>'; break;
                case 'C': $output .= '</ol>'; break;
                case 'D': $output .= '</table>'; break;
                case 'E': $output .= '</div>'; break;
            }

            //статистика
            $count = count($values);
            if ($count > 0) {
                $max_val = max($values);
                $min_val = min($values);
                $sum_val = array_sum($values);
                $avg_val = $sum_val / $count;
            } else {
                $max_val = $min_val = $sum_val = $avg_val = 'нет данных';
            }

            //вывод
            echo $function_description;
            
            echo "<div class='results-section'>";
            echo "<h2>Результаты табулирования (тип вёрстки: $type)</h2>";
            echo $output;
            echo "</div>";
            
            echo "<div class='statistics-card'>";
            echo "<h3>Статистика (по числовым значениям)</h3>";
            echo "<div class='stats-grid'>";
            echo "<div class='stat-item'><span class='stat-label'>Максимум:</span> <span class='stat-value'>$max_val</span></div>";
            echo "<div class='stat-item'><span class='stat-label'>Минимум:</span> <span class='stat-value'>$min_val</span></div>";
            echo "<div class='stat-item'><span class='stat-label'>Сумма:</span> <span class='stat-value'>$sum_val</span></div>";
            echo "<div class='stat-item'><span class='stat-label'>Среднее:</span> <span class='stat-value'>" . round($avg_val, 3) . "</span></div>";
            echo "</div>";
            echo "</div>";

            $footer_type = $type;
            ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>© 2026 Жидкова Алиса Алексеевна | Группа 241-351</p>
                <p class="footer-type">Тип вёрстки: <?php echo $footer_type; ?></p>
                <p class="footer-date">
                    <?php 
                    date_default_timezone_set('Europe/Moscow');
                    echo "Сформировано " . date('d.m.Y') . " в " . date('H:i:s'); 
                    ?>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>