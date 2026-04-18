@echo off
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 -e "DROP DATABASE IF EXISTS appsalon_mvc_php"
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < C:\xampp\htdocs\appsalon\database.sql
echo Database imported successfully!
