# Интеграция Group

В проект добавлена сущность учебной группы и полный путь создания записи:

`POST /groups` -> `StoreGroupRequest` -> `GroupController` -> `GroupService` -> `Group`.

## Структура

- `Database/Migrations/001_create_groups_table.php` создаёт таблицу `groups` с полями `name`, `course`, `specialty`, временными метками и ограничениями.
- `Models/Group.php` хранит модель и метод создания записи.
- `Http/Requests/StoreGroupRequest.php` проверяет обязательность, длину названия и курс от 1 до 6.
- `Services/GroupService.php` выполняет сохранение и переводит ошибку уникальности в понятное сообщение.
- `Http/Controllers/GroupController.php` принимает только проверенные данные и возвращает созданную модель.
- `routes.php` связывает POST-маршрут с контроллером.

## Запуск демонстрации

```bash
php group_demo.php АГРО-101 1 Агрономия
```

Для запуска нужен PHP с расширением `pdo_sqlite`. Повторная отправка того же имени вернёт ошибку уникальности.
