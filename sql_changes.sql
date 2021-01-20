
ALTER TABLE `blogs` ADD `trending_post` BOOLEAN NOT NULL DEFAULT FALSE AFTER `featured_post`;
ALTER TABLE `comments` CHANGE `blog_id` `blog_id` INT(10) UNSIGNED NULL, CHANGE `user_id` `user_id` INT(10) UNSIGNED NULL, CHANGE `parent_id` `parent_id` INT(10) UNSIGNED NULL;
