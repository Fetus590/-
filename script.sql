-- кодировка
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS real_estate;
CREATE DATABASE real_estate DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE real_estate;

-- CREATE (важен порядок)
SOURCE create_object_class.sql;
SOURCE create_realty_object.sql;
SOURCE create_owner.sql;
SOURCE create_assessment.sql;
SOURCE create_reestr.sql;

-- INSERT (важен порядок)
SOURCE insert_object_class.sql;
SOURCE insert_realty_object.sql;
SOURCE insert_owner.sql;
SOURCE insert_assessment.sql;
SOURCE insert_reestr.sql;

SET FOREIGN_KEY_CHECKS = 1;

-- Проверка
SHOW TABLES;

-- Отчёты
SOURCE select_reestr.sql;
SOURCE select_movement.sql;
