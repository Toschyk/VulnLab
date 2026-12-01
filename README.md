# VulnLab

Учебно-уязвимое приложение. Не публиковать в интернет.

## Установка
1. OSPanel 5 → domains\localhost\
2. phpMyAdmin → SQL → install.sql
3. http://localhost/ → admin / admin123

## Сброс среды
http://localhost/reset.php → пароль RESET_VULNLAB

## Карта уязвимостей
| # | Файл | Уязвимость | Payload | Защита |
|---|------|-----------|---------|--------|
| 1 | auth.php | SQLi login | `admin' -- ` | prepare |
| ... | ... | ... | ... | ... |

## Предупреждения
- Только localhost
- 2 RCE (upload, ping) + deserialization
- Не использовать пароли из leak.txt где-либо ещё