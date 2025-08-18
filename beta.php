<?php
$config = require __DIR__ . '/config.php';
require __DIR__ . '/db_utils.php';

try {
    $pdo = new PDO(
        "pgsql:host={$config['db']['host']};dbname={$config['db']['dbname']}",
        $config['db']['user'],
        $config['db']['password']
    );

    if (!dbHasTables($pdo, ['categories', 'products'])) {
        echo "Таблицы не найдены, выполняем init_db.sql...\n";

        try {
            $sql = file_get_contents(__DIR__ . '/init_db.sql');
            if ($sql === false) {
                throw new RuntimeException("Не удалось прочитать init_db.sql");
            }
            $pdo->exec($sql);
            echo "init_db.sql успешно выполнен.\n";
        } catch (PDOException $e) {
            echo "Ошибка выполнения init_db.sql: " . $e->getMessage() . "\n";
        } catch (RuntimeException $e) {
            echo "Ошибка: " . $e->getMessage() . "\n";
        }
    } else {
        echo "База уже инициализирована, таблицы существуют.\n";
    }
} catch (PDOException $e) {
    echo "Ошибка подключения к базе: " . $e->getMessage() . "\n";
}

$n = isset($_GET['n']) ? intval($_GET['n']) : 10;
for ($i = 0; $i < $n; $i++) {
     include __DIR__ . '/alpha.php';
}
echo "Запущено $n заказов.\n";