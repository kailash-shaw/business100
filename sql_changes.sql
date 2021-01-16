/**:- 16-01_2021 -:**/
ALTER TABLE `users` CHANGE `first_name` `first_name` VARCHAR(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;

ALTER TABLE `users` ADD `last_signedin_date` TIMESTAMP NULL AFTER `status`;
