/*!40101 SET @OLD_CHARACTER_SET_CLIENT = @@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS = @@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION = @@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE = @@TIME_ZONE */;
/*!40103 SET TIME_ZONE = '+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS = @@UNIQUE_CHECKS, UNIQUE_CHECKS = 0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS = 0 */;
/*!40101 SET @OLD_SQL_MODE = @@SQL_MODE, SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES = @@SQL_NOTES, SQL_NOTES = 0 */;

CREATE DATABASE IF NOT EXISTS sibers CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sibers;

create table roles
(
    id   int auto_increment
        primary key,
    name varchar(50) not null,
    constraint name
        unique (name)
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

create table users
(
    id            int unsigned auto_increment
        primary key,
    login         varchar(50)                                                not null,
    password_hash varchar(255)                                               not null,
    first_name    varchar(50)                                                not null,
    last_name     varchar(50)                                                not null,
    gender        enum ('male', 'female', 'other') default 'other'           null,
    birth_date    date                                                       null,
    created_at    timestamp                        default CURRENT_TIMESTAMP null,
    updated_at    timestamp                        default CURRENT_TIMESTAMP null on update CURRENT_TIMESTAMP,
    constraint login
        unique (login)
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

create table role_user
(
    user_id int unsigned not null,
    role_id int          not null,
    primary key (user_id, role_id),
    constraint role_user_ibfk_1
        foreign key (user_id) references users (id),
    constraint role_user_ibfk_2
        foreign key (role_id) references roles (id)
);

create index role_id
    on role_user (role_id);

insert into roles
values (1, 'admin');


INSERT INTO `users`
VALUES (1, 'admin', '$2y$10$pmH0thXXa/zevzm9eceSHOdXB9EfKeCRwFygQeZdntteOiFbnIEwS', 'Иван', 'Иванов', 'male',
        '1980-01-01', '2025-09-25 13:00:07', '2025-09-25 13:17:41'),
       (2, 'user1', '$2y$10$5xfcM/0ZiMOjHr80GraKGO6AN6HTMm8.SA.B3xV7.QZLeOhY2hCaO', 'Федор', 'Федоров',
        'male', '2014-02-21', '2025-09-25 13:01:21', '2025-09-25 13:17:41'),
       (3, 'user2', '$2y$10$GP8xp/ldXzlk9iSemwl2oeT0Q1VrhsW0nwQTSGz1G0hmsRXLic41y', 'Валерий',
        'Валериев', 'male', '2009-02-18', '2025-09-25 13:02:39', '2025-09-25 13:17:41'),
       (4, 'user3', '$2y$10$x0jIVr8cbgvgZBGVvLRby.M4K4IRXL..FjkrlH/EYXGEqlNgyeMCO', 'Анастасия',
        'Анастасьева', 'female', '2014-02-22', '2025-09-25 13:03:13', '2025-09-25 13:17:41'),
       (5, 'user4', '$2y$10$kK1W7Yuo8NMzogTxXn8Bre4g8HBEbQLZrQ2aLWNADdN0RzrC7805y', 'Мария', 'Мариева',
        'female', '2003-02-22', '2025-09-25 13:04:13', '2025-09-25 13:17:41'),
       (6, 'user5`', '$2y$10$f8w.c7YYvWVQMl6r.8owyuhngWqEKL.kjR1p0gD5JiZN0t4ayFkDi', 'Константин',
        'Константинов', 'male', '2007-07-09', '2025-09-25 13:04:48', '2025-09-25 13:17:41'),
       (7, 'user6', '$2y$10$qtg15f95WBMVEf84VsSrpuGpT3lYNVAqBMA.4O2r8JDBt9oXHPgx2', 'Александр',
        'Александров', 'male', '1994-02-22', '2025-09-25 13:12:12', '2025-09-25 13:12:12'),
       (8, 'user7', '$2y$10$M1Cjj8IHWJwlTdokFxRQU.zzSDYPuGWYYuUsSoX8SsP/m0J958hja', 'Елизавета',
        'Елаева', 'female', '2008-06-14', '2025-09-25 13:12:45', '2025-09-25 13:12:45'),
       (9, 'user8', '$2y$10$urWbRSNnHzZlMrvWW0HgsewkoGtuDG1bA5njcNEQFP2eiflnndEZO', 'Надежда',
        'Надеждина', 'female', '2008-07-25', '2025-09-25 13:13:21', '2025-09-25 13:13:21'),
       (10, 'user9', '$2y$10$hZq5UgVRLqeST1I4wkwWoeZ5yYoWjfyeRNGHPo/QjcJy5opMtRHW.', 'Геннадий',
        'Геннадиев', 'male', '2002-09-07', '2025-09-25 13:14:10', '2025-09-25 13:14:10'),
       (11, 'user10', '$2y$10$qLzIngyjzbKlDJ4lX9nD6uqfhSoUGfpKNaMRbGjNR6klLtfPiUabu', 'Владимир',
        'Владимиров', 'male', '2006-05-13', '2025-09-25 13:14:53', '2025-09-25 13:14:53');

INSERT INTO role_user
VALUES (1, 1);
