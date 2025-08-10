-- Вставляем случайные записи
INSERT INTO `application` (`certificate_number`, `privileges`, `achievements`, `enrollee_id`, 
                           `subject1`, `subject1_mark`, `subject2`, `subject2_mark`, `subject3`, `subject3_mark`,
                           `sum_mark`, `id_fac`, `state`, `en_state`)
SELECT
    CONCAT('CERT', LPAD(FLOOR(RAND() * 10000), 4, '0')),  -- Генерация сертификатов
    CASE 
       WHEN RAND() <= 0.20 THEN 'Льгота-1'
       WHEN RAND() <= 0.5 THEN 'Льгота-2'
       WHEN RAND() <= 0.75 THEN 'Льгота-3'
       ELSE 'Нет'
    END,                          -- Генерация привилегий
    CASE 
       WHEN RAND() <= 0.20 THEN 'ВОШ'
       WHEN RAND() <= 0.5 THEN 'Шаг_в_будущее'
       WHEN RAND() <= 0.75 THEN 'Русский_медвежонок'
       ELSE 'Нет'
    END,                    -- Генерация достижений
    FLOOR(RAND() * 50) + 1,                               -- Генерация enrollee_id
    'Subject1', ROUND(RAND() * 100),                        -- Генерация предметов и оценок
    'Subject2', ROUND(RAND() * 100),
    'Subject3', ROUND(RAND() * 100),
    ROUND((RAND() * 100 + RAND() * 100 + RAND() * 100)),  -- Генерация средней оценки
    1,        -- Генерация id_fac 2, 3, 4 с разным запросом
    CASE 
       WHEN RAND() <= 0.20 THEN '0'
       WHEN RAND() <= 0.5 THEN '1'
       WHEN RAND() <= 0.75 THEN '2'
       ELSE '3'
    END,             -- Генерация состояния
    'в обработке'
FROM
    information_schema.tables,
    (SELECT @i := 0) AS dummy
LIMIT 100;

-- 
INSERT INTO `enrollee` (`name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`)
SELECT
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михаил'
       WHEN RAND() <= 0.4 THEN 'Сергей'
       WHEN RAND() <= 0.6 THEN 'Анатолий'
       WHEN RAND() <= 0.8 THEN 'Иван'
       ELSE 'Даниил'
    END,
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михайлович'
       WHEN RAND() <= 0.4 THEN 'Сергеевич'
       WHEN RAND() <= 0.6 THEN 'Анатольевич'
       WHEN RAND() <= 0.8 THEN 'Иванович'
       ELSE 'Даниилович'
    END,
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михайлов'
       WHEN RAND() <= 0.4 THEN 'Сергеев'
       WHEN RAND() <= 0.6 THEN 'Анатольев'
       WHEN RAND() <= 0.8 THEN 'Иванов'
       ELSE 'Данонов'
    END,
    CONCAT(CASE 
       WHEN RAND() <= 0.2 THEN 'Mi'
       WHEN RAND() <= 0.4 THEN 'Se'
       WHEN RAND() <= 0.6 THEN 'An'
       WHEN RAND() <= 0.8 THEN 'Iv'
       ELSE 'Da'
    END, LPAD(FLOOR(RAND() * 1000), 5, '0'), CASE 
       WHEN RAND() <= 0.2 THEN '@yanadex.ru'
       WHEN RAND() <= 0.4 THEN '@maili.ru'
       WHEN RAND() <= 0.6 THEN '@mephist.ru'
       WHEN RAND() <= 0.8 THEN '@kakto.ru'
       ELSE '@nikak.ru'
    END),
    CONCAT(LPAD(FLOOR(RAND() * 1000000000), 10, '0')),
    CONCAT(LPAD(FLOOR(RAND() * 1000000000), 10, '0')),
    'enrollee'
FROM
    information_schema.tables,
    (SELECT @i := 0) AS dummy
LIMIT 50;


--
INSERT INTO `inspector` (`name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`)
SELECT
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михаил'
       WHEN RAND() <= 0.4 THEN 'Сергей'
       WHEN RAND() <= 0.6 THEN 'Анатолий'
       WHEN RAND() <= 0.8 THEN 'Иван'
       ELSE 'Даниил'
    END,
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михайлович'
       WHEN RAND() <= 0.4 THEN 'Сергеевич'
       WHEN RAND() <= 0.6 THEN 'Анатольевич'
       WHEN RAND() <= 0.8 THEN 'Иванович'
       ELSE 'Даниилович'
    END,
    CASE 
       WHEN RAND() <= 0.2 THEN 'Михайлов'
       WHEN RAND() <= 0.4 THEN 'Сергеев'
       WHEN RAND() <= 0.6 THEN 'Анатольев'
       WHEN RAND() <= 0.8 THEN 'Иванов'
       ELSE 'Данонов'
    END,
    CONCAT(CASE 
       WHEN RAND() <= 0.2 THEN 'Mi'
       WHEN RAND() <= 0.4 THEN 'Se'
       WHEN RAND() <= 0.6 THEN 'An'
       WHEN RAND() <= 0.8 THEN 'Iv'
       ELSE 'Da'
    END, LPAD(FLOOR(RAND() * 1000), 5, '0'), CASE 
       WHEN RAND() <= 0.2 THEN '@yanadex.ru'
       WHEN RAND() <= 0.4 THEN '@maili.ru'
       WHEN RAND() <= 0.6 THEN '@mephist.ru'
       WHEN RAND() <= 0.8 THEN '@kakto.ru'
       ELSE '@nikak.ru'
    END),
    CONCAT(LPAD(FLOOR(RAND() * 1000000000), 10, '0')),
    CONCAT(LPAD(FLOOR(RAND() * 1000000000), 10, '0')),
    'inspector'
FROM
    information_schema.tables,
    (SELECT @i := 0) AS dummy
LIMIT 10;


-- Вставляем случайные записи
INSERT INTO `new_results_exam` (`enrollee_id`, `subject1`, `subject2`, `subject3`, `subject1_mark`, `subject2_mark`, `subject3_mark`)
SELECT
    ROW_NUMBER() OVER() AS enrollee_id,
    'subject1',
    'subject2',
    'subject3',
    ROUND(RAND() * 100),
    ROUND(RAND() * 100),
    ROUND(RAND() * 100)
FROM
    information_schema.tables
LIMIT 100;





-- trigger
DELIMITER //

CREATE TRIGGER sum_mark1
BEFORE INSERT
ON application
FOR EACH ROW
BEGIN
  IF NEW.subject1_mark IS NOT NULL AND NEW.subject2_mark IS NOT NULL THEN
    SET NEW.sum_mark = NEW.subject1_mark + NEW.subject2_mark + NEW.subject3_mark;
  END IF;
END;
//

DELIMITER ;




--
DELIMITER //

CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        VALUES (NEW.id, NULL, NULL, NULL, NULL);
    END IF;
END//

DELIMITER ;


--copy | концепция верная, но работать не будет. Ниже реализация верного запроса
DELIMITER //

CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        VALUES (
            NEW.id,
            SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id,
            NULL,
            NEW.id_fac,
            SUM(
                MAX(SELECT `subject1_mark` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id, NEW.subject1_mark),
                MAX(SELECT `subject2_mark` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id, NEW.subject2_mark),
                MAX(SELECT `subject3_mark` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id, NEW.subject3_mark)
            )
        )    
    END IF;
END//

DELIMITER ;



-- верный запрос (оибка заключалась в несоответствии типов данных)
DELIMITER //
CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        SELECT
            NEW.id,
            (SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id),
            NULL,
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
END//

DELIMITER ;













BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark, res_mark2, res_mark3, res, sel1, sel2, sel3, sel4, sel5, sel6, sel7, sel8, sel9)
        SELECT
            NEW.id,
            (SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id),
            NULL,
            NEW.id_fac,
            GREATEST(
                COALESCE((SELECT subject1_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                COALESCE(NEW.subject1_mark, 0)
            ),
            GREATEST(
                COALESCE((SELECT subject2_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                COALESCE(NEW.subject2_mark, 0)
            ),
            GREATEST(
                COALESCE((SELECT subject3_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject3_mark, 0)
            ),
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
            ),
            (SELECT subject1_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),
            (SELECT subject2_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),
            (SELECT subject3_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),
            COALESCE(NEW.subject1_mark, 0),
            COALESCE(NEW.subject2_mark, 0),
            COALESCE(NEW.subject3_mark, 0),
            COALESCE((SELECT subject1_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
            COALESCE((SELECT subject2_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
            COALESCE((SELECT subject3_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0);
    END IF;
END









DELIMITER //
CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        SELECT
            NEW.id,
            (SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id),
            NULL,
            NEW.id_fac,
             
            CASE
                WHEN COALESCE((SELECT MAX(subject1_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0) >= COALESCE(NEW.subject1_mark, 0) THEN
                    COALESCE((SELECT MAX(subject1_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0)
                ELSE
                    COALESCE(NEW.subject1_mark, 0)
            END +
            CASE
                WHEN COALESCE((SELECT MAX(subject2_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0) >= COALESCE(NEW.subject2_mark, 0) THEN
                    COALESCE((SELECT MAX(subject2_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0)
                ELSE
                    COALESCE(NEW.subject2_mark, 0)
            END +
            CASE
                WHEN COALESCE((SELECT MAX(subject3_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0) >= COALESCE(NEW.subject3_mark, 0) THEN
                    COALESCE((SELECT MAX(subject3_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0)
                ELSE
                    COALESCE(NEW.subject3_mark, 0)
    END IF;
END//

DELIMITER ;























DELIMITER //
CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        SELECT
            NEW.id,
            (SELECT id FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id LIMIT 1),
            NULL,
            NEW.id_fac,
            GREATEST(
                COALESCE((SELECT MAX(subject1_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject1_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT MAX(subject2_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject2_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT MAX(subject3_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject3_mark, 0)
            );

        -- Выводим промежуточный результат
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Триггер выполнился. Промежуточные результаты: ' ||
            GREATEST(
                COALESCE((SELECT MAX(subject1_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject1_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT MAX(subject2_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject2_mark, 0)
            ) +
            GREATEST(
                COALESCE((SELECT MAX(subject3_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                COALESCE(NEW.subject3_mark, 0)
            );
    END IF;
END//
DELIMITER ;
DELIMITER //

CREATE TRIGGER application_state_trigger
AFTER UPDATE ON application
FOR EACH ROW
BEGIN
    DECLARE new_results_id INT;

    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Получаем значение id из подзапроса
        SET new_results_id = (SELECT id FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id LIMIT 1);

        -- Вставляем данные в таблицу report, только если new_results_id не является NULL
        IF new_results_id IS NOT NULL THEN
            INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
            VALUES (
                NEW.id,
                new_results_id,
                NULL,
                NEW.id_fac,
                GREATEST(
                    COALESCE((SELECT MAX(subject1_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                    COALESCE((SELECT MAX(subject1_mark) FROM application WHERE enrollee_id = NEW.enrollee_id), 0)
                ) +
                GREATEST(
                    COALESCE((SELECT MAX(subject2_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                    COALESCE((SELECT MAX(subject2_mark) FROM application WHERE enrollee_id = NEW.enrollee_id), 0)
                ) +
                GREATEST(
                    COALESCE((SELECT MAX(subject3_mark) FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                    COALESCE((SELECT MAX(subject3_mark) FROM application WHERE enrollee_id = NEW.enrollee_id), 0)
                ));
        END IF;
    END IF;
END //

DELIMITER ;















CREATE TRIGGER `application_state_trigger` AFTER UPDATE ON `application`
 FOR EACH ROW BEGIN
    -- Проверяем, было ли обновлено поле state на значение 3
    IF NEW.state = 3 THEN
        -- Вставляем данные в таблицу report
        INSERT INTO report (application_id, new_results_id_exam, inspector_id, group_e, res_mark)
        SELECT
            NEW.id,
            (SELECT `id` FROM `new_results_exam` WHERE `enrollee_id` = NEW.enrollee_id),
            NULL,
            NEW.id_fac,
            GREATEST(
                COALESCE((SELECT subject1_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                NEW.subject1_mark
            ) +
            GREATEST(
                COALESCE((SELECT subject2_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id),0),
                NEW.subject2_mark
            ) +
            GREATEST(
                COALESCE((SELECT subject3_mark FROM new_results_exam WHERE enrollee_id = NEW.enrollee_id), 0),
                NEW.subject3_mark
            );
    END IF;
END