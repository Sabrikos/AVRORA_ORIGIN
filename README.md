# AVRORA_ORIGIN

Локальная копия сайта на Bitrix для похоронного бюро «Аврора».

## Как запустить локально

1. Установить PHP 8.3 и MySQL/MariaDB.
2. Склонировать репозиторий:

```bash
git clone https://github.com/Sabrikos/AVRORA_ORIGIN.git
cd AVRORA_ORIGIN
```

3. Импортировать базу данных проекта в локальную БД, например `avrora`.
4. Скопировать примеры локальных конфигов:

```bash
cp bitrix/.settings.example.php bitrix/.settings.php
cp bitrix/php_interface/dbconn.example.php bitrix/php_interface/dbconn.php
```

На Windows можно сделать то же самое через проводник или PowerShell:

```powershell
Copy-Item bitrix/.settings.example.php bitrix/.settings.php
Copy-Item bitrix/php_interface/dbconn.example.php bitrix/php_interface/dbconn.php
```

5. В файлах `bitrix/.settings.php` и `bitrix/php_interface/dbconn.php` указать локальные доступы к базе данных.
6. Запустить проект из корня:

```bash
php -S 127.0.0.1:8000 -t .
```

Для VS Code/Five Server в проекте оставлены `fiveserver.config.js` и вспомогательный роутер в `.vscode/`.

## Что не хранится в Git

В репозиторий не добавляются локальные конфиги с доступами, кэши Bitrix, временные файлы, логи, бэкапы, SQL-дампы и сгенерированные resize-изображения.

Базу данных нужно передавать отдельно безопасным способом. SQL-дампы намеренно игнорируются, чтобы случайно не загрузить их на GitHub.
