/**:- 16-01_2021 -:**/
ALTER TABLE `users` CHANGE `first_name` `first_name` VARCHAR(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;

ALTER TABLE `users` ADD `last_signedin_date` TIMESTAMP NULL AFTER `status`;

ALTER TABLE `users` ADD `phone_no` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `status`, ADD `company_name` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `phone_no`, ADD `company_info` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `company_name`, ADD `company_size` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `company_info`, ADD `hear_about_us` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `company_size`, ADD `credit_card_no` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `hear_about_us`, ADD `expiry_month` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `credit_card_no`, ADD `expiry_year` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `expiry_month`, ADD `card_cvv` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `expiry_year`;


/**:- 17-01_2021 -:**/
ALTER TABLE `users` ADD `provider` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `remember_token`, ADD `provider_id` VARCHAR(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `provider`;

ALTER TABLE `users` ADD `profile_pic` VARCHAR(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL AFTER `dob`;

/**:- 18-01_2021 -:**/

ALTER TABLE `blogs` CHANGE `bolg_name` `blog_name` VARCHAR(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;


