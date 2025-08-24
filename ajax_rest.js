$(document).ready(function () {
    $("#ipForm").submit(function (event) {
        event.preventDefault(); // чтобы форма не перезагружала страницу

        var ip = $("#ip").val(); // получаем значение IP из input

        // Отправляем запрос через AJAX к серверу
        $.ajax({
            type: "POST",
            url: "index.php", // отправка на тот же файл
            data: { ip: ip }, // передаем IP на сервер
            dataType: "json",
            success: function (result) {
                if (result && result.location) {
                    // Обрабатываем ответ и выводим информацию
                    $("#result").html(
                        "<b>Город:</b> " + result.location.data.city + "<br>" +
                        "<b>Регион:</b> " + result.location.data.region + "<br>" +
                        "<b>Страна:</b> " + result.location.data.country
                    );
                } else {
                    $("#result").html("Информация не найдена");
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("Ошибка: ", textStatus, errorThrown);
                $("#result").html("Ошибка при запросе");
            }
        });
    });
});