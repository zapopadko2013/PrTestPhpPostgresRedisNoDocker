<?php
$config = require __DIR__ . '/config.php';
require __DIR__ . '/db_utils.php';

try {
    $db = new PDO(
        "pgsql:host={$config['db']['host']};dbname={$config['db']['dbname']}",
        $config['db']['user'],
        $config['db']['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Проверяем наличие таблицы orders
    if (!dbHasTables($db, ['orders'])) {
        echo json_encode(['error' => 'Таблица orders не найдена']);
        exit;
    }

    $sql = '
        SELECT 
    MIN(created_at) as "Время начала", 
    MAX(created_at) as "Время окончания", 
    COUNT(*) as "Записей", 
    SUM(quantity) as "Товаров", 
    name as "Категория"
    FROM (
    SELECT 
        o.created_at, 
        o.quantity, 
        c.name
    FROM orders o
    INNER JOIN products p ON o.product_id = p.id
    INNER JOIN categories c ON p.category_id = c.id
    WHERE o.created_at IS NOT NULL
    ORDER BY o.created_at DESC
    LIMIT 100
    ) t
    GROUP BY name
    ORDER BY name;
    ';

    $stmt = $db->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}