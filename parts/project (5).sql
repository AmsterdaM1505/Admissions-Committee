-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 18 2024 г., 21:33
-- Версия сервера: 8.0.31
-- Версия PHP: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `project`
--

-- --------------------------------------------------------

--
-- Структура таблицы `application`
--

DROP TABLE IF EXISTS `application`;
CREATE TABLE IF NOT EXISTS `application` (
  `id` int NOT NULL AUTO_INCREMENT,
  `certificate_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `privileges` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `achievements` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `enrollee_id` int NOT NULL,
  `subject1` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject1_mark` int NOT NULL,
  `subject2` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject2_mark` int NOT NULL,
  `subject3` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject3_mark` int NOT NULL,
  `sum_mark` int NOT NULL,
  `id_fac` int NOT NULL,
  `state` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `en_state` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_enrollee_faculty` (`enrollee_id`,`id_fac`),
  KEY `id_fac` (`id_fac`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `application`
--

INSERT INTO `application` (`id`, `certificate_number`, `privileges`, `achievements`, `enrollee_id`, `subject1`, `subject1_mark`, `subject2`, `subject2_mark`, `subject3`, `subject3_mark`, `sum_mark`, `id_fac`, `state`, `en_state`) VALUES
(1, '123', 'Льгота-1', 'ВОШ', 1, 'subject1', 100, 'subject2', 100, 'subject3', 100, 300, 1, '4', 'зачислен'),
(2, '123', 'Льгота-2', 'ВОШ', 1, 'рус', 100, '123', 100, '100', 100, 300, 2, '2', 'не зачислен');

--
-- Триггеры `application`
--
DROP TRIGGER IF EXISTS `application_state_trigger`;
DELIMITER $$
CREATE TRIGGER `application_state_trigger` AFTER UPDATE ON `application` FOR EACH ROW BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        SELECT
            NEW.id,
            (SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id),
            1,
            NEW.id_fac,
            GREATEST(
                COALESCE((SELECT subject1_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                COALESCE(NEW.subject1_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT subject2_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                COALESCE(NEW.subject2_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT subject3_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject3_mark, 0)
            );
    END IF;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `sum_mark1`;
DELIMITER $$
CREATE TRIGGER `sum_mark1` BEFORE INSERT ON `application` FOR EACH ROW BEGIN
  IF NEW.subject1_mark IS NOT NULL AND NEW.subject2_mark IS NOT NULL THEN
    SET NEW.sum_mark = NEW.subject1_mark + NEW.subject2_mark + NEW.subject3_mark;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `application_changing`
--

DROP TABLE IF EXISTS `application_changing`;
CREATE TABLE IF NOT EXISTS `application_changing` (
  `id` int NOT NULL,
  `certificate_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `privileges` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `achivements` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `enrollee_id` int NOT NULL,
  `subject1` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject1_mark` int NOT NULL,
  `subject2` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject2_mark` int NOT NULL,
  `subject3` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject3_mark` int NOT NULL,
  `sum_mark` int NOT NULL,
  `id_fac` int NOT NULL,
  `state` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `enrollee`
--

DROP TABLE IF EXISTS `enrollee`;
CREATE TABLE IF NOT EXISTS `enrollee` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `second_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `passport` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `enrollee`
--

INSERT INTO `enrollee` (`id`, `name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`) VALUES
(1, 'Egor113', 'Egor223', 'Egor333', 'Egor@e223', '333', '55555555223', 'enrollee'),
(2, 'Иван', 'Иванов', 'Иванович', 'Iv@mail.ru', '123', '1234567890', 'enrollee'),
(3, 'Петр', 'Петров', 'Петрович', 'Pe@gmail.com', '321', '098764321', 'enrollee'),
(5, '2', '2', '2', '2@eee', '2', '2', 'enrollee'),
(6, '2', '2', '2', 'Egor@e224', '22', '2', 'enrollee'),
(7, 'Egor11', 'f', 'f', 'f@e', 'f', '222', 'enrollee'),
(8, 'Egor11', 'f', 'f', 'f@eeee', '1233445', '222', 'enrollee'),
(9, 'Egor11', 'f', 'f', 'f@eeeeerrrr', 'tgghh', '222', 'enrollee'),
(10, 'Egor11', 'f', 'f', 'f@eeeeerrrr33', '333', '222', 'enrollee'),
(11, 'Egor11', 'f', 'f', 'f@eeeeerrrr33ee', '2343', '222', 'enrollee'),
(12, 'Egor11', 'f', 'f', 'f@eeeeerrrr33eer', '2343', '222', 'enrollee'),
(13, 'Egor11', 'f', 'f', 'f@eeeeerrrr33eer1', '2343', '222', 'enrollee'),
(14, 'Egor11', 'f', 'f', 'f@eeeeerrrr33eer12', '2343', '222', 'enrollee'),
(15, 'Egor11', 'f', 'f', 'f@r', '33', '222', 'enrollee'),
(16, 'Правильныйаякс', 'Правильныйаякс', 'Правильныйаякс', 'prav@ajajkc', '1212', '1212', 'enrollee'),
(17, 'Правильныйаякс', 'Правильныйаякс', 'Правильныйаякс', 'prav@ajajkccc', '123124', '1212', 'enrollee'),
(18, 'Egor1111', 'Egor2111', 'Egor3111', 'Egor@e1111111', '111', '111111111111', 'enrollee'),
(19, 'Михаил', 'Михайлович', 'Иванов', 'Iv00928@maili.ru', '0168276677', '0813981731', 'enrollee'),
(20, 'Сергей', 'Анатольевич', 'Анатольев', 'An00676@yanadex.ru', '0687476189', '0006380359', 'enrollee'),
(21, 'Анатолий', 'Анатольевич', 'Михайлов', 'Se00292@kakto.ru', '0539325656', '0479440675', 'enrollee'),
(22, 'Иван', 'Михайлович', 'Михайлов', 'An00456@mephist.ru', '0359932866', '0591629495', 'enrollee'),
(23, 'Анатолий', 'Даниилович', 'Сергеев', 'Iv00399@maili.ru', '0444646020', '0974612867', 'enrollee'),
(24, 'Анатолий', 'Анатольевич', 'Сергеев', 'An00725@yanadex.ru', '0367092055', '0509824890', 'enrollee'),
(25, 'Анатолий', 'Иванович', 'Сергеев', 'Mi00590@kakto.ru', '0037346689', '0841690853', 'enrollee'),
(26, 'Михаил', 'Иванович', 'Сергеев', 'Se00976@kakto.ru', '0113561851', '0945263298', 'enrollee'),
(27, 'Сергей', 'Сергеевич', 'Анатольев', 'Iv00495@mephist.ru', '0668240040', '0075664157', 'enrollee'),
(28, 'Анатолий', 'Сергеевич', 'Иванов', 'An00878@mephist.ru', '0124312811', '0627844961', 'enrollee'),
(29, 'Анатолий', 'Анатольевич', 'Михайлов', 'An00817@nikak.ru', '0624843729', '0347645671', 'enrollee'),
(30, 'Сергей', 'Сергеевич', 'Михайлов', 'Se00411@mephist.ru', '0526936960', '0886119050', 'enrollee'),
(31, 'Анатолий', 'Сергеевич', 'Анатольев', 'Se00423@maili.ru', '0718739283', '0720726880', 'enrollee'),
(32, 'Сергей', 'Михайлович', 'Анатольев', 'Iv00225@mephist.ru', '0636381108', '0010747595', 'enrollee'),
(33, 'Михаил', 'Сергеевич', 'Михайлов', 'Mi00299@mephist.ru', '0730499827', '0416068072', 'enrollee'),
(34, 'Сергей', 'Даниилович', 'Сергеев', 'Mi00785@mephist.ru', '0011909230', '0128925046', 'enrollee'),
(35, 'Анатолий', 'Сергеевич', 'Иванов', 'Se00426@mephist.ru', '0966796524', '0640983377', 'enrollee'),
(36, 'Анатолий', 'Анатольевич', 'Анатольев', 'Se00547@maili.ru', '0518938437', '0387440889', 'enrollee'),
(37, 'Анатолий', 'Сергеевич', 'Михайлов', 'An00667@maili.ru', '0407216050', '0212125019', 'enrollee'),
(38, 'Анатолий', 'Анатольевич', 'Анатольев', 'Se00391@maili.ru', '0553672742', '0909790534', 'enrollee'),
(39, 'Иван', 'Даниилович', 'Михайлов', 'An00971@kakto.ru', '0591605510', '0956184155', 'enrollee'),
(40, 'Михаил', 'Михайлович', 'Иванов', 'Se00075@maili.ru', '0381256684', '0144707905', 'enrollee'),
(41, 'Анатолий', 'Иванович', 'Михайлов', 'Da00820@kakto.ru', '0837010066', '0933355622', 'enrollee'),
(42, 'Михаил', 'Анатольевич', 'Анатольев', 'Mi00618@mephist.ru', '0960552622', '0323683654', 'enrollee'),
(43, 'Анатолий', 'Сергеевич', 'Анатольев', 'An00591@yanadex.ru', '0377142921', '0794026728', 'enrollee'),
(44, 'Анатолий', 'Иванович', 'Сергеев', 'An00626@yanadex.ru', '0256870984', '0202295586', 'enrollee'),
(45, 'Анатолий', 'Даниилович', 'Сергеев', 'An00751@yanadex.ru', '0206490105', '0755916561', 'enrollee'),
(46, 'Михаил', 'Сергеевич', 'Сергеев', 'Se00598@yanadex.ru', '0775951464', '0536850338', 'enrollee'),
(47, 'Сергей', 'Иванович', 'Анатольев', 'An00566@yanadex.ru', '0258991190', '0719928848', 'enrollee'),
(48, 'Анатолий', 'Сергеевич', 'Иванов', 'Se00211@maili.ru', '0374852544', '0085921876', 'enrollee'),
(49, 'Сергей', 'Сергеевич', 'Анатольев', 'Mi00797@mephist.ru', '0064739771', '0535400478', 'enrollee'),
(50, 'Анатолий', 'Иванович', 'Сергеев', 'Iv00716@yanadex.ru', '0040892783', '0089645959', 'enrollee'),
(51, 'Сергей', 'Сергеевич', 'Анатольев', 'An00052@yanadex.ru', '0613088802', '0603607641', 'enrollee'),
(52, 'Михаил', 'Михайлович', 'Сергеев', 'Mi00011@mephist.ru', '0342745195', '0054968086', 'enrollee'),
(53, 'Сергей', 'Анатольевич', 'Сергеев', 'Se00995@mephist.ru', '0442369492', '0277110669', 'enrollee'),
(54, 'Михаил', 'Сергеевич', 'Иванов', 'Se00616@nikak.ru', '0689322873', '0692617954', 'enrollee'),
(55, 'Анатолий', 'Сергеевич', 'Сергеев', 'An00308@yanadex.ru', '0413815047', '0866003204', 'enrollee'),
(56, 'Михаил', 'Анатольевич', 'Сергеев', 'Se00031@yanadex.ru', '0334191803', '0414543530', 'enrollee'),
(57, 'Михаил', 'Михайлович', 'Сергеев', 'An00571@mephist.ru', '0532343107', '0435921252', 'enrollee'),
(58, 'Анатолий', 'Сергеевич', 'Сергеев', 'Se00800@yanadex.ru', '0034617370', '0910648615', 'enrollee'),
(59, 'Анатолий', 'Сергеевич', 'Сергеев', 'An00217@maili.ru', '0131454431', '0482655617', 'enrollee'),
(60, 'Михаил', 'Сергеевич', 'Сергеев', 'Mi00820@mephist.ru', '0110742564', '0935188669', 'enrollee'),
(61, 'Анатолий', 'Сергеевич', 'Сергеев', 'Iv00242@mephist.ru', '0834855243', '0324239026', 'enrollee'),
(62, 'Михаил', 'Иванович', 'Сергеев', 'Se00854@maili.ru', '0576400993', '0712426487', 'enrollee'),
(63, 'Сергей', 'Сергеевич', 'Анатольев', 'An00296@yanadex.ru', '0486550889', '0206633179', 'enrollee'),
(64, 'Сергей', 'Даниилович', 'Михайлов', 'An00190@nikak.ru', '0117738846', '0185512313', 'enrollee'),
(65, 'Сергей', 'Сергеевич', 'Михайлов', 'Se00379@maili.ru', '0408930010', '0436075579', 'enrollee'),
(66, 'Анатолий', 'Анатольевич', 'Михайлов', 'Se00506@mephist.ru', '0504854032', '0362665207', 'enrollee'),
(67, 'Анатолий', 'Иванович', 'Сергеев', 'Se00694@yanadex.ru', '0252532791', '0061842680', 'enrollee'),
(68, 'Анатолий', 'Даниилович', 'Сергеев', 'Se00892@maili.ru', '0037850718', '0022247835', 'enrollee');

-- --------------------------------------------------------

--
-- Структура таблицы `faculties`
--

DROP TABLE IF EXISTS `faculties`;
CREATE TABLE IF NOT EXISTS `faculties` (
  `id` int NOT NULL,
  `faculties_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `faculties`
--

INSERT INTO `faculties` (`id`, `faculties_name`) VALUES
(1, 'Факультет Информационных Технологий'),
(2, 'Факультет Электроники и Робототехники'),
(3, 'Факультет Авиационной и Космической Техники'),
(4, 'Факультет Инженерии Материалов');

-- --------------------------------------------------------

--
-- Структура таблицы `inspector`
--

DROP TABLE IF EXISTS `inspector`;
CREATE TABLE IF NOT EXISTS `inspector` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `second_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `passport` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `inspector`
--

INSERT INTO `inspector` (`id`, `name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`) VALUES
(1, 'Egor1', 'Egor2', 'Egor3', 'Egor@e2', '123', '55555555', 'inspector'),
(2, 'Egor11', 'Egor22', 'Egor33', 'Egor@e22', '321', '5555555522', 'inspector'),
(3, 'Василий', 'Васильев', 'Васильевич', 'Vas@yandex.ru', '456', '1029384756', 'inspector'),
(4, 'Максим', 'Максимов', 'Максимович', 'Ma@mephi.ru', '654', '6574839201', 'inspector'),
(5, 'Семён', 'Семёнов', 'Семёнович', 'Ce@gmail.com', '1617', '2222', 'inspector'),
(6, 'Egor1', 'Egor2', 'Egor3', 'Egor@e1111', '111', '111111111111', 'inspector'),
(7, 'Egor1', 'Egor22', 'Egor3', 'dffdfdf@rrr', '111', '1234123', 'inspector'),
(8, '2', 'f', 'f', 'ertete@dgdg', '12323', '1234123', 'inspector'),
(9, 'Директор', 'Директоров', 'Директорович', 'Director@director', '123', '1234123456', 'boss');

-- --------------------------------------------------------

--
-- Структура таблицы `new_results_exam`
--

DROP TABLE IF EXISTS `new_results_exam`;
CREATE TABLE IF NOT EXISTS `new_results_exam` (
  `id` int NOT NULL AUTO_INCREMENT,
  `enrollee_id` int NOT NULL,
  `subject1` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject2` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject3` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject1_mark` int NOT NULL,
  `subject2_mark` int NOT NULL,
  `subject3_mark` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `new_results_exam`
--

INSERT INTO `new_results_exam` (`id`, `enrollee_id`, `subject1`, `subject2`, `subject3`, `subject1_mark`, `subject2_mark`, `subject3_mark`) VALUES
(1, 1, 'subject1', 'subject2', 'subject3', 84, 65, 70),
(2, 2, 'subject1', 'subject2', 'subject3', 55, 64, 57),
(3, 3, 'subject1', 'subject2', 'subject3', 91, 87, 59),
(4, 4, 'subject1', 'subject2', 'subject3', 35, 97, 79),
(5, 5, 'subject1', 'subject2', 'subject3', 5, 87, 22),
(6, 6, 'subject1', 'subject2', 'subject3', 47, 68, 2),
(7, 7, 'subject1', 'subject2', 'subject3', 6, 22, 94),
(8, 8, 'subject1', 'subject2', 'subject3', 4, 39, 82),
(9, 9, 'subject1', 'subject2', 'subject3', 93, 17, 7),
(10, 10, 'subject1', 'subject2', 'subject3', 83, 93, 17),
(11, 11, 'subject1', 'subject2', 'subject3', 8, 88, 15),
(12, 12, 'subject1', 'subject2', 'subject3', 11, 9, 13),
(13, 13, 'subject1', 'subject2', 'subject3', 39, 56, 63),
(14, 14, 'subject1', 'subject2', 'subject3', 48, 49, 4),
(15, 15, 'subject1', 'subject2', 'subject3', 70, 37, 78),
(16, 16, 'subject1', 'subject2', 'subject3', 76, 46, 5),
(17, 17, 'subject1', 'subject2', 'subject3', 85, 12, 5),
(18, 18, 'subject1', 'subject2', 'subject3', 90, 34, 1),
(19, 19, 'subject1', 'subject2', 'subject3', 1, 3, 11),
(20, 20, 'subject1', 'subject2', 'subject3', 46, 97, 45),
(21, 21, 'subject1', 'subject2', 'subject3', 38, 52, 48),
(22, 22, 'subject1', 'subject2', 'subject3', 83, 70, 3),
(23, 23, 'subject1', 'subject2', 'subject3', 4, 11, 41),
(24, 24, 'subject1', 'subject2', 'subject3', 73, 44, 1),
(25, 25, 'subject1', 'subject2', 'subject3', 73, 62, 89),
(26, 26, 'subject1', 'subject2', 'subject3', 59, 31, 74),
(27, 27, 'subject1', 'subject2', 'subject3', 81, 80, 56),
(28, 28, 'subject1', 'subject2', 'subject3', 44, 48, 10),
(29, 29, 'subject1', 'subject2', 'subject3', 5, 97, 67),
(30, 30, 'subject1', 'subject2', 'subject3', 47, 33, 25),
(31, 31, 'subject1', 'subject2', 'subject3', 24, 44, 51),
(32, 32, 'subject1', 'subject2', 'subject3', 23, 60, 30),
(33, 33, 'subject1', 'subject2', 'subject3', 72, 70, 33),
(34, 34, 'subject1', 'subject2', 'subject3', 54, 73, 4),
(35, 35, 'subject1', 'subject2', 'subject3', 100, 87, 37),
(36, 36, 'subject1', 'subject2', 'subject3', 22, 99, 29),
(37, 37, 'subject1', 'subject2', 'subject3', 50, 64, 68),
(38, 38, 'subject1', 'subject2', 'subject3', 50, 45, 75),
(39, 39, 'subject1', 'subject2', 'subject3', 41, 80, 77),
(40, 40, 'subject1', 'subject2', 'subject3', 45, 95, 40),
(41, 41, 'subject1', 'subject2', 'subject3', 16, 61, 54),
(42, 42, 'subject1', 'subject2', 'subject3', 89, 83, 48),
(43, 43, 'subject1', 'subject2', 'subject3', 92, 17, 6),
(44, 44, 'subject1', 'subject2', 'subject3', 81, 84, 80),
(45, 45, 'subject1', 'subject2', 'subject3', 47, 93, 25),
(46, 46, 'subject1', 'subject2', 'subject3', 47, 61, 62),
(47, 47, 'subject1', 'subject2', 'subject3', 30, 61, 18),
(48, 48, 'subject1', 'subject2', 'subject3', 5, 73, 51),
(49, 49, 'subject1', 'subject2', 'subject3', 34, 18, 88),
(50, 50, 'subject1', 'subject2', 'subject3', 87, 71, 91);

-- --------------------------------------------------------

--
-- Структура таблицы `report`
--

DROP TABLE IF EXISTS `report`;
CREATE TABLE IF NOT EXISTS `report` (
  `id` int NOT NULL AUTO_INCREMENT,
  `application_id` int NOT NULL,
  `new_results_id_exam` int NOT NULL,
  `inspector_id` int NOT NULL,
  `group_e` int NOT NULL,
  `res_mark` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `inspector_id` (`inspector_id`),
  KEY `application_id` (`application_id`),
  KEY `new_results_id_exam` (`new_results_id_exam`),
  KEY `group_e` (`group_e`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `report`
--

INSERT INTO `report` (`id`, `application_id`, `new_results_id_exam`, `inspector_id`, `group_e`, `res_mark`) VALUES
(1, 1, 1, 1, 1, '300'),
(2, 2, 1, 2, 2, '300');

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `application`
--
ALTER TABLE `application`
  ADD CONSTRAINT `application_ibfk_1` FOREIGN KEY (`enrollee_id`) REFERENCES `enrollee` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `application_ibfk_2` FOREIGN KEY (`id_fac`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`inspector_id`) REFERENCES `inspector` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `report_ibfk_2` FOREIGN KEY (`application_id`) REFERENCES `application` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `report_ibfk_3` FOREIGN KEY (`new_results_id_exam`) REFERENCES `new_results_exam` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `report_ibfk_4` FOREIGN KEY (`group_e`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
