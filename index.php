<?php
// Проверка, если данные передаются через POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ip'])) {
    $ip = $_POST['ip'];
    $token = 'c5d638970e3d6da70bc99806ca1e55f46c5509fb';  // Токен для Dadata

    // URL для запроса к API
    $url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address?ip=" . $ip;

    // Инициализируем cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Token ' . $token
    ]);

    // Выполняем запрос
    $response = curl_exec($ch);
    curl_close($ch);

    // Возвращаем ответ в формате JSON
    echo $response;
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IP Locator</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="ajax_rest.js"></script>
</head>
<body>
    <h1>IP Locator</h1>
    <form id="ipForm">
        <label for="ip">Введите IP-адрес:</label>
        <input type="text" id="ip" name="ip" required>
        <button type="submit">Получить информацию</button>
    </form>
    <div id="result"></div>
</body>
</html>