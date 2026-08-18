-- The Piggy Bank Project - complete MySQL/MariaDB schema.
--
-- This is a fresh-install schema for the database configured by
-- config/app_local.php. It deliberately does not DROP an existing database.
-- Store all application timestamps in UTC and render them in the user's
-- timezone at the application boundary.
--
-- Conceptual ERD terminology is mapped to the product terminology as follows:
--   MODULE          -> courses
--   PAGE            -> lessons
--   CARD            -> lesson_blocks
--   MODULE_PROGRESS -> lesson_progress (aggregated by the enrolment view)
--   RESPONSE        -> quiz_responses + quiz_response_options

CREATE DATABASE IF NOT EXISTS `team151_app`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `team151_app`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ---------------------------------------------------------------------------
-- Accounts
-- ---------------------------------------------------------------------------

CREATE TABLE `users` (
    `id` CHAR(36) NOT NULL,
    `first_name` VARCHAR(128) NOT NULL,
    `last_name` VARCHAR(128) NOT NULL,
    `display_name` VARCHAR(128) DEFAULT NULL,
    `email` VARCHAR(254) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'learner',
    `status` VARCHAR(20) NOT NULL DEFAULT 'active',
    `phone` VARCHAR(32) DEFAULT NULL,
    `avatar_path` VARCHAR(255) DEFAULT NULL,
    `last_login_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    `nonce` CHAR(128) DEFAULT NULL,
    `nonce_expiry` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role_status` (`role`, `status`),
    CONSTRAINT `chk_users_role`
        CHECK (`role` IN ('learner', 'admin')),
    CONSTRAINT `chk_users_status`
        CHECK (`status` IN ('active', 'disabled'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Course catalogue
-- ---------------------------------------------------------------------------

CREATE TABLE `course_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `description` VARCHAR(500) DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_course_categories_name` (`name`),
    UNIQUE KEY `uq_course_categories_slug` (`slug`),
    KEY `idx_course_categories_listing` (`is_active`, `display_order`),
    CONSTRAINT `chk_course_categories_active`
        CHECK (`is_active` IN (FALSE, TRUE))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(191) NOT NULL,
    `short_description` VARCHAR(500) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `difficulty` VARCHAR(20) NOT NULL DEFAULT 'beginner',
    `is_free` BOOLEAN NOT NULL DEFAULT TRUE,
    `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
    `thumbnail_path` VARCHAR(255) DEFAULT NULL,
    `icon_name` VARCHAR(100) DEFAULT NULL,
    `theme_colour` VARCHAR(20) DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created_by` CHAR(36) DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_courses_slug` (`slug`),
    KEY `idx_courses_catalogue`
        (`status`, `category_id`, `difficulty`, `display_order`),
    KEY `idx_courses_published_at` (`published_at`),
    KEY `idx_courses_created_by` (`created_by`),
    FULLTEXT KEY `ft_courses_search`
        (`title`, `short_description`, `description`),
    CONSTRAINT `fk_courses_category`
        FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `fk_courses_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE SET NULL,
    CONSTRAINT `chk_courses_difficulty`
        CHECK (`difficulty` IN ('beginner', 'intermediate', 'advanced')),
    CONSTRAINT `chk_courses_free`
        CHECK (`is_free` IN (FALSE, TRUE)),
    CONSTRAINT `chk_courses_status`
        CHECK (`status` IN ('draft', 'published', 'archived'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audiences` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `minimum_age` TINYINT UNSIGNED DEFAULT NULL,
    `maximum_age` TINYINT UNSIGNED DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_audiences_name` (`name`),
    UNIQUE KEY `uq_audiences_slug` (`slug`),
    CONSTRAINT `chk_audiences_age_range`
        CHECK (
            (`minimum_age` IS NULL AND `maximum_age` IS NULL)
            OR
            (`minimum_age` IS NOT NULL AND `maximum_age` IS NOT NULL
                AND `minimum_age` <= `maximum_age`)
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses_audiences` (
    `course_id` BIGINT UNSIGNED NOT NULL,
    `audience_id` BIGINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`course_id`, `audience_id`),
    KEY `idx_courses_audiences_audience` (`audience_id`, `course_id`),
    CONSTRAINT `fk_courses_audiences_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_courses_audiences_audience`
        FOREIGN KEY (`audience_id`) REFERENCES `audiences` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tags` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_tags_name` (`name`),
    UNIQUE KEY `uq_tags_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses_tags` (
    `course_id` BIGINT UNSIGNED NOT NULL,
    `tag_id` BIGINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`course_id`, `tag_id`),
    KEY `idx_courses_tags_tag` (`tag_id`, `course_id`),
    CONSTRAINT `fk_courses_tags_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_courses_tags_tag`
        FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A lesson is the UI-level equivalent of PAGE in the conceptual ERD.
CREATE TABLE `lessons` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(191) NOT NULL,
    `summary` VARCHAR(500) DEFAULT NULL,
    `estimated_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `display_order` SMALLINT UNSIGNED NOT NULL,
    `is_preview` BOOLEAN NOT NULL DEFAULT FALSE,
    `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_lessons_course_slug` (`course_id`, `slug`),
    UNIQUE KEY `uq_lessons_course_order` (`course_id`, `display_order`),
    UNIQUE KEY `uq_lessons_id_course` (`id`, `course_id`),
    KEY `idx_lessons_listing` (`course_id`, `status`, `display_order`),
    CONSTRAINT `fk_lessons_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_lessons_preview`
        CHECK (`is_preview` IN (FALSE, TRUE)),
    CONSTRAINT `chk_lessons_status`
        CHECK (`status` IN ('draft', 'published', 'archived'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A lesson block is the UI-level equivalent of CARD in the conceptual ERD.
CREATE TABLE `lesson_blocks` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lesson_id` BIGINT UNSIGNED NOT NULL,
    `block_type` VARCHAR(20) NOT NULL DEFAULT 'text',
    `title` VARCHAR(180) DEFAULT NULL,
    `body` LONGTEXT DEFAULT NULL,
    `media_url` VARCHAR(500) DEFAULT NULL,
    `media_alt_text` VARCHAR(255) DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_lesson_blocks_order` (`lesson_id`, `display_order`),
    UNIQUE KEY `uq_lesson_blocks_id_lesson` (`id`, `lesson_id`),
    CONSTRAINT `fk_lesson_blocks_lesson`
        FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_lesson_blocks_type`
        CHECK (`block_type` IN (
                                'text',
                                'image',
                                'video',
                                'callout',
                                'activity',
                                'download',
                                'key_concept',
                                'list',
                                'steps',
                                'comparison',
                                'example',
                                'table'
            ))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Enrolment and learning progress
-- ---------------------------------------------------------------------------

CREATE TABLE `enrolments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` CHAR(36) NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'not_started',
    `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `started_at` TIMESTAMP NULL DEFAULT NULL,
    `last_accessed_at` TIMESTAMP NULL DEFAULT NULL,
    `completed_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_enrolments_user_course` (`user_id`, `course_id`),
    UNIQUE KEY `uq_enrolments_id_course` (`id`, `course_id`),
    KEY `idx_enrolments_user_status` (`user_id`, `status`),
    KEY `idx_enrolments_course_status` (`course_id`, `status`),
    CONSTRAINT `fk_enrolments_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_enrolments_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_enrolments_status`
        CHECK (`status` IN (
            'not_started', 'in_progress', 'completed', 'withdrawn'
        )),
    CONSTRAINT `chk_enrolments_completed_at`
        CHECK (`status` <> 'completed' OR `completed_at` IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- course_id is intentionally repeated here so composite foreign keys can
-- guarantee that the enrolment and lesson belong to the same course.
CREATE TABLE `lesson_progress` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `enrolment_id` BIGINT UNSIGNED NOT NULL,
    `lesson_id` BIGINT UNSIGNED NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'not_started',
    `resume_block_id` BIGINT UNSIGNED DEFAULT NULL,
    `resume_offset_seconds` INT UNSIGNED NOT NULL DEFAULT 0,
    `started_at` TIMESTAMP NULL DEFAULT NULL,
    `last_accessed_at` TIMESTAMP NULL DEFAULT NULL,
    `completed_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_lesson_progress_enrolment_lesson`
        (`enrolment_id`, `lesson_id`),
    KEY `idx_lesson_progress_enrolment_status`
        (`enrolment_id`, `status`),
    KEY `idx_lesson_progress_lesson` (`lesson_id`),
    KEY `idx_lesson_progress_resume` (`resume_block_id`, `lesson_id`),
    CONSTRAINT `fk_lesson_progress_enrolment_course`
        FOREIGN KEY (`enrolment_id`, `course_id`)
        REFERENCES `enrolments` (`id`, `course_id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_lesson_progress_lesson_course`
        FOREIGN KEY (`lesson_id`, `course_id`)
        REFERENCES `lessons` (`id`, `course_id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_lesson_progress_resume_block`
        FOREIGN KEY (`resume_block_id`, `lesson_id`)
        REFERENCES `lesson_blocks` (`id`, `lesson_id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_lesson_progress_status`
        CHECK (`status` IN ('not_started', 'in_progress', 'completed')),
    CONSTRAINT `chk_lesson_progress_completed_at`
        CHECK (`status` <> 'completed' OR `completed_at` IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `course_bookmarks` (
    `user_id` CHAR(36) NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`, `course_id`),
    KEY `idx_course_bookmarks_course` (`course_id`, `created`),
    CONSTRAINT `fk_course_bookmarks_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_course_bookmarks_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `course_reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` CHAR(36) NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `review_text` TEXT DEFAULT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_course_reviews_user_course` (`user_id`, `course_id`),
    KEY `idx_course_reviews_course_status`
        (`course_id`, `status`, `created`),
    CONSTRAINT `fk_course_reviews_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_course_reviews_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_course_reviews_rating`
        CHECK (`rating` BETWEEN 1 AND 5),
    CONSTRAINT `chk_course_reviews_status`
        CHECK (`status` IN ('pending', 'published', 'rejected'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Quizzes, attempts and answers
-- ---------------------------------------------------------------------------

-- A course has at most one final quiz, matching the conceptual ERD. A quiz
-- with no course is a placement/recommendation quiz from the catalogue CTA.
CREATE TABLE `quizzes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id` BIGINT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(191) NOT NULL,
    `description` VARCHAR(500) DEFAULT NULL,
    `quiz_type` VARCHAR(20) NOT NULL,
    `pass_percentage` DECIMAL(5,2) DEFAULT NULL,
    `maximum_attempts` SMALLINT UNSIGNED DEFAULT NULL,
    `shuffle_questions` BOOLEAN NOT NULL DEFAULT FALSE,
    `shuffle_options` BOOLEAN NOT NULL DEFAULT FALSE,
    `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quizzes_slug` (`slug`),
    UNIQUE KEY `uq_quizzes_course` (`course_id`),
    UNIQUE KEY `uq_quizzes_id_course` (`id`, `course_id`),
    KEY `idx_quizzes_type_status` (`quiz_type`, `status`),
    CONSTRAINT `fk_quizzes_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_quizzes_scope`
        CHECK (
            (`quiz_type` = 'course_final' AND `course_id` IS NOT NULL)
            OR
            (`quiz_type` = 'recommendation' AND `course_id` IS NULL)
        ),
    CONSTRAINT `chk_quizzes_pass_percentage`
        CHECK (
            (`quiz_type` = 'course_final'
                AND `pass_percentage` BETWEEN 0.00 AND 100.00)
            OR
            (`quiz_type` = 'recommendation'
                AND `pass_percentage` IS NULL)
        ),
    CONSTRAINT `chk_quizzes_maximum_attempts`
        CHECK (`maximum_attempts` IS NULL OR `maximum_attempts` > 0),
    CONSTRAINT `chk_quizzes_shuffle_questions`
        CHECK (`shuffle_questions` IN (FALSE, TRUE)),
    CONSTRAINT `chk_quizzes_shuffle_options`
        CHECK (`shuffle_options` IN (FALSE, TRUE)),
    CONSTRAINT `chk_quizzes_status`
        CHECK (`status` IN ('draft', 'published', 'archived'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_questions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `quiz_id` BIGINT UNSIGNED NOT NULL,
    `prompt` TEXT NOT NULL,
    `question_type` VARCHAR(20) NOT NULL DEFAULT 'single_choice',
    `points` DECIMAL(7,2) NOT NULL DEFAULT 1.00,
    `feedback` TEXT DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL,
    `is_required` BOOLEAN NOT NULL DEFAULT TRUE,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quiz_questions_order` (`quiz_id`, `display_order`),
    UNIQUE KEY `uq_quiz_questions_id_quiz` (`id`, `quiz_id`),
    CONSTRAINT `fk_quiz_questions_quiz`
        FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_quiz_questions_type`
        CHECK (`question_type` IN (
            'single_choice', 'multiple_choice', 'true_false', 'short_text'
        )),
    CONSTRAINT `chk_quiz_questions_points`
        CHECK (`points` >= 0.00),
    CONSTRAINT `chk_quiz_questions_required`
        CHECK (`is_required` IN (FALSE, TRUE))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_question_options` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `question_id` BIGINT UNSIGNED NOT NULL,
    `option_text` TEXT NOT NULL,
    `is_correct` BOOLEAN NOT NULL DEFAULT FALSE,
    `feedback` TEXT DEFAULT NULL,
    `display_order` SMALLINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quiz_question_options_order`
        (`question_id`, `display_order`),
    UNIQUE KEY `uq_quiz_question_options_id_question`
        (`id`, `question_id`),
    KEY `idx_quiz_question_options_correct`
        (`question_id`, `is_correct`),
    CONSTRAINT `fk_quiz_question_options_question`
        FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_quiz_question_options_correct`
        CHECK (`is_correct` IN (FALSE, TRUE))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- course_id is repeated to prove that a course attempt uses the quiz and
-- enrolment for the same course. Recommendation attempts use either user_id
-- or an anonymous visitor_token and do not use an enrolment.
CREATE TABLE `quiz_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `quiz_id` BIGINT UNSIGNED NOT NULL,
    `course_id` BIGINT UNSIGNED DEFAULT NULL,
    `enrolment_id` BIGINT UNSIGNED DEFAULT NULL,
    `user_id` CHAR(36) DEFAULT NULL,
    `visitor_token` CHAR(36) DEFAULT NULL,
    `attempt_number` SMALLINT UNSIGNED NOT NULL,
    `quiz_title_snapshot` VARCHAR(180) NOT NULL,
    `pass_percentage_snapshot` DECIMAL(5,2) DEFAULT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'in_progress',
    `question_count` SMALLINT UNSIGNED DEFAULT NULL,
    `correct_count` SMALLINT UNSIGNED DEFAULT NULL,
    `possible_points` DECIMAL(9,2) DEFAULT NULL,
    `earned_points` DECIMAL(9,2) DEFAULT NULL,
    `score_percentage` DECIMAL(5,2) DEFAULT NULL,
    `passed` BOOLEAN DEFAULT NULL,
    `started_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `submitted_at` TIMESTAMP NULL DEFAULT NULL,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quiz_attempts_id_quiz` (`id`, `quiz_id`),
    UNIQUE KEY `uq_quiz_attempts_enrolment_number`
        (`quiz_id`, `enrolment_id`, `attempt_number`),
    UNIQUE KEY `uq_quiz_attempts_user_number`
        (`quiz_id`, `user_id`, `attempt_number`),
    UNIQUE KEY `uq_quiz_attempts_visitor_number`
        (`quiz_id`, `visitor_token`, `attempt_number`),
    KEY `idx_quiz_attempts_enrolment_status`
        (`enrolment_id`, `status`, `started_at`),
    KEY `idx_quiz_attempts_user_status`
        (`user_id`, `status`, `started_at`),
    KEY `idx_quiz_attempts_visitor` (`visitor_token`, `started_at`),
    KEY `idx_quiz_attempts_quiz_course` (`quiz_id`, `course_id`),
    CONSTRAINT `fk_quiz_attempts_quiz`
        FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `fk_quiz_attempts_quiz_course`
        FOREIGN KEY (`quiz_id`, `course_id`)
        REFERENCES `quizzes` (`id`, `course_id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `fk_quiz_attempts_enrolment_course`
        FOREIGN KEY (`enrolment_id`, `course_id`)
        REFERENCES `enrolments` (`id`, `course_id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_quiz_attempts_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_quiz_attempts_actor_scope`
        CHECK (
            (`course_id` IS NOT NULL
                AND `enrolment_id` IS NOT NULL
                AND `user_id` IS NULL
                AND `visitor_token` IS NULL)
            OR
            (`course_id` IS NULL
                AND `enrolment_id` IS NULL
                AND (
                    (`user_id` IS NOT NULL AND `visitor_token` IS NULL)
                    OR
                    (`user_id` IS NULL AND `visitor_token` IS NOT NULL)
                ))
        ),
    CONSTRAINT `chk_quiz_attempts_number`
        CHECK (`attempt_number` > 0),
    CONSTRAINT `chk_quiz_attempts_status`
        CHECK (`status` IN ('in_progress', 'submitted', 'abandoned')),
    CONSTRAINT `chk_quiz_attempts_counts`
        CHECK (
            (`question_count` IS NULL AND `correct_count` IS NULL)
            OR
            (`question_count` IS NOT NULL AND `correct_count` IS NOT NULL
                AND `correct_count` <= `question_count`)
        ),
    CONSTRAINT `chk_quiz_attempts_points`
        CHECK (
            (`possible_points` IS NULL AND `earned_points` IS NULL)
            OR
            (`possible_points` IS NOT NULL AND `earned_points` IS NOT NULL
                AND `possible_points` >= 0.00
                AND `earned_points` >= 0.00
                AND `earned_points` <= `possible_points`)
        ),
    CONSTRAINT `chk_quiz_attempts_score`
        CHECK (`score_percentage` IS NULL
            OR `score_percentage` BETWEEN 0.00 AND 100.00),
    CONSTRAINT `chk_quiz_attempts_pass_mark`
        CHECK (
            (`course_id` IS NOT NULL
                AND `pass_percentage_snapshot` BETWEEN 0.00 AND 100.00)
            OR
            (`course_id` IS NULL AND `pass_percentage_snapshot` IS NULL)
        ),
    CONSTRAINT `chk_quiz_attempts_passed`
        CHECK (`passed` IS NULL OR `passed` IN (FALSE, TRUE)),
    CONSTRAINT `chk_quiz_attempts_submitted`
        CHECK (
            `status` <> 'submitted'
            OR
            (`submitted_at` IS NOT NULL
                AND `question_count` IS NOT NULL
                AND `correct_count` IS NOT NULL
                AND `possible_points` IS NOT NULL
                AND `earned_points` IS NOT NULL
                AND `score_percentage` IS NOT NULL
                AND (`pass_percentage_snapshot` IS NULL
                    OR `passed` IS NOT NULL))
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create one response row per attempt question when an attempt starts. This
-- preserves the wording and marking result even if an administrator later
-- edits the published question.
CREATE TABLE `quiz_responses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `attempt_id` BIGINT UNSIGNED NOT NULL,
    `question_id` BIGINT UNSIGNED NOT NULL,
    `quiz_id` BIGINT UNSIGNED NOT NULL,
    `question_prompt_snapshot` TEXT NOT NULL,
    `question_type_snapshot` VARCHAR(20) NOT NULL,
    `correct_answer_snapshot` TEXT DEFAULT NULL,
    `answer_text` TEXT DEFAULT NULL,
    `is_correct` BOOLEAN DEFAULT NULL,
    `points_awarded` DECIMAL(7,2) DEFAULT NULL,
    `feedback_snapshot` TEXT DEFAULT NULL,
    `feedback_shown` BOOLEAN NOT NULL DEFAULT FALSE,
    `answered_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quiz_responses_attempt_question`
        (`attempt_id`, `question_id`),
    UNIQUE KEY `uq_quiz_responses_id_question` (`id`, `question_id`),
    KEY `idx_quiz_responses_attempt_quiz` (`attempt_id`, `quiz_id`),
    KEY `idx_quiz_responses_question_quiz` (`question_id`, `quiz_id`),
    CONSTRAINT `fk_quiz_responses_attempt_quiz`
        FOREIGN KEY (`attempt_id`, `quiz_id`)
        REFERENCES `quiz_attempts` (`id`, `quiz_id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_quiz_responses_question_quiz`
        FOREIGN KEY (`question_id`, `quiz_id`)
        REFERENCES `quiz_questions` (`id`, `quiz_id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_quiz_responses_type`
        CHECK (`question_type_snapshot` IN (
            'single_choice', 'multiple_choice', 'true_false', 'short_text'
        )),
    CONSTRAINT `chk_quiz_responses_correct`
        CHECK (`is_correct` IS NULL OR `is_correct` IN (FALSE, TRUE)),
    CONSTRAINT `chk_quiz_responses_points`
        CHECK (`points_awarded` IS NULL OR `points_awarded` >= 0.00),
    CONSTRAINT `chk_quiz_responses_feedback_shown`
        CHECK (`feedback_shown` IN (FALSE, TRUE))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A separate join table supports both single-choice and multiple-choice
-- responses without storing comma-separated option IDs.
CREATE TABLE `quiz_response_options` (
    `response_id` BIGINT UNSIGNED NOT NULL,
    `option_id` BIGINT UNSIGNED NOT NULL,
    `question_id` BIGINT UNSIGNED NOT NULL,
    `option_text_snapshot` TEXT NOT NULL,
    `was_correct_snapshot` BOOLEAN NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`response_id`, `option_id`),
    KEY `idx_quiz_response_options_option_question`
        (`option_id`, `question_id`),
    CONSTRAINT `fk_quiz_response_options_response_question`
        FOREIGN KEY (`response_id`, `question_id`)
        REFERENCES `quiz_responses` (`id`, `question_id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_quiz_response_options_option_question`
        FOREIGN KEY (`option_id`, `question_id`)
        REFERENCES `quiz_question_options` (`id`, `question_id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_quiz_response_options_correct`
        CHECK (`was_correct_snapshot` IN (FALSE, TRUE))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Each placement-quiz option can contribute a weight to one or more courses.
CREATE TABLE `recommendation_option_courses` (
    `option_id` BIGINT UNSIGNED NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `weight` DECIMAL(7,2) NOT NULL DEFAULT 1.00,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`option_id`, `course_id`),
    KEY `idx_recommendation_option_courses_course`
        (`course_id`, `option_id`),
    CONSTRAINT `fk_recommendation_option_courses_option`
        FOREIGN KEY (`option_id`) REFERENCES `quiz_question_options` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_recommendation_option_courses_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Persist the ranked result so a recommendation remains reproducible after
-- recommendation weights change.
CREATE TABLE `course_recommendations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `attempt_id` BIGINT UNSIGNED NOT NULL,
    `course_id` BIGINT UNSIGNED NOT NULL,
    `score` DECIMAL(9,2) NOT NULL,
    `recommendation_rank` SMALLINT UNSIGNED NOT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_course_recommendations_attempt_course`
        (`attempt_id`, `course_id`),
    UNIQUE KEY `uq_course_recommendations_attempt_rank`
        (`attempt_id`, `recommendation_rank`),
    KEY `idx_course_recommendations_course` (`course_id`, `created`),
    CONSTRAINT `fk_course_recommendations_attempt`
        FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `fk_course_recommendations_course`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE,
    CONSTRAINT `chk_course_recommendations_rank`
        CHECK (`recommendation_rank` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Certificates and enquiries
-- ---------------------------------------------------------------------------

CREATE TABLE `certificates` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `enrolment_id` BIGINT UNSIGNED NOT NULL,
    `certificate_code` VARCHAR(64) NOT NULL,
    `issued_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `revoked_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_certificates_enrolment` (`enrolment_id`),
    UNIQUE KEY `uq_certificates_code` (`certificate_code`),
    CONSTRAINT `fk_certificates_enrolment`
        FOREIGN KEY (`enrolment_id`) REFERENCES `enrolments` (`id`)
        ON UPDATE RESTRICT ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- user_id is nullable: both authenticated users and visitors can submit.
-- Sender details are snapshots and remain available if an account is removed.
CREATE TABLE `enquiries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` CHAR(36) DEFAULT NULL,
    `full_name` VARCHAR(180) NOT NULL,
    `email` VARCHAR(254) NOT NULL,
    `subject` VARCHAR(180) NOT NULL,
    `message` TEXT NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'new',
    `assigned_admin_id` CHAR(36) DEFAULT NULL,
    `resolved_at` TIMESTAMP NULL DEFAULT NULL,
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_enquiries_status_created` (`status`, `created`),
    KEY `idx_enquiries_user` (`user_id`, `created`),
    KEY `idx_enquiries_assignee`
        (`assigned_admin_id`, `status`),
    CONSTRAINT `fk_enquiries_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE SET NULL,
    CONSTRAINT `fk_enquiries_assignee`
        FOREIGN KEY (`assigned_admin_id`) REFERENCES `users` (`id`)
        ON UPDATE RESTRICT ON DELETE SET NULL,
    CONSTRAINT `chk_enquiries_status`
        CHECK (`status` IN ('new', 'in_progress', 'resolved', 'spam')),
    CONSTRAINT `chk_enquiries_resolved_at`
        CHECK (`status` <> 'resolved' OR `resolved_at` IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Existing ContentBlocks CMS plugin
-- ---------------------------------------------------------------------------

CREATE TABLE `content_blocks` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `parent` VARCHAR(128) NOT NULL,
    `slug` VARCHAR(128) NOT NULL,
    `label` VARCHAR(255) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `type` VARCHAR(32) NOT NULL,
    `value` TEXT DEFAULT NULL,
    `previous_value` TEXT DEFAULT NULL,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_content_blocks_slug` (`slug`),
    KEY `idx_content_blocks_parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Read models for the catalogue and learner dashboard
-- ---------------------------------------------------------------------------

CREATE OR REPLACE VIEW `course_catalogue_summary` AS
SELECT
    c.`id` AS `course_id`,
    c.`category_id`,
    cc.`name` AS `category_name`,
    cc.`slug` AS `category_slug`,
    c.`title`,
    c.`slug`,
    c.`short_description`,
    c.`difficulty`,
    c.`is_free`,
    c.`thumbnail_path`,
    c.`icon_name`,
    c.`theme_colour`,
    c.`display_order`,
    COALESCE(ls.`lesson_count`, 0) AS `lesson_count`,
    COALESCE(ls.`estimated_minutes`, 0) AS `estimated_minutes`,
    COALESCE(rs.`average_rating`, 0.00) AS `average_rating`,
    COALESCE(rs.`review_count`, 0) AS `review_count`,
    COALESCE(es.`learner_count`, 0) AS `learner_count`,
    COALESCE(bs.`bookmark_count`, 0) AS `bookmark_count`,
    c.`published_at`
FROM `courses` c
INNER JOIN `course_categories` cc ON cc.`id` = c.`category_id`
LEFT JOIN (
    SELECT
        l.`course_id`,
        COUNT(*) AS `lesson_count`,
        COALESCE(SUM(l.`estimated_minutes`), 0) AS `estimated_minutes`
    FROM `lessons` l
    WHERE l.`status` = 'published'
    GROUP BY l.`course_id`
) ls ON ls.`course_id` = c.`id`
LEFT JOIN (
    SELECT
        r.`course_id`,
        ROUND(AVG(r.`rating`), 2) AS `average_rating`,
        COUNT(*) AS `review_count`
    FROM `course_reviews` r
    WHERE r.`status` = 'published'
    GROUP BY r.`course_id`
) rs ON rs.`course_id` = c.`id`
LEFT JOIN (
    SELECT
        e.`course_id`,
        COUNT(*) AS `learner_count`
    FROM `enrolments` e
    WHERE e.`status` <> 'withdrawn'
    GROUP BY e.`course_id`
) es ON es.`course_id` = c.`id`
LEFT JOIN (
    SELECT
        b.`course_id`,
        COUNT(*) AS `bookmark_count`
    FROM `course_bookmarks` b
    GROUP BY b.`course_id`
) bs ON bs.`course_id` = c.`id`
WHERE c.`status` = 'published' AND cc.`is_active` = TRUE;

CREATE OR REPLACE VIEW `enrolment_progress_summary` AS
SELECT
    e.`id` AS `enrolment_id`,
    e.`user_id`,
    e.`course_id`,
    e.`status` AS `enrolment_status`,
    COALESCE(ls.`lesson_count`, 0) AS `lesson_count`,
    COALESCE(ps.`completed_lesson_count`, 0) AS `completed_lesson_count`,
    CASE
        WHEN COALESCE(ls.`lesson_count`, 0) = 0 THEN 0.00
        ELSE ROUND(
            100.00 * COALESCE(ps.`completed_lesson_count`, 0)
            / ls.`lesson_count`,
            2
        )
    END AS `lesson_completion_percentage`,
    COALESCE(qs.`final_quiz_passed`, 0) AS `final_quiz_passed`,
    qs.`best_quiz_score_percentage`,
    e.`last_accessed_at`,
    e.`completed_at`
FROM `enrolments` e
LEFT JOIN (
    SELECT l.`course_id`, COUNT(*) AS `lesson_count`
    FROM `lessons` l
    WHERE l.`status` = 'published'
    GROUP BY l.`course_id`
) ls ON ls.`course_id` = e.`course_id`
LEFT JOIN (
    SELECT
        lp.`enrolment_id`,
        COUNT(*) AS `completed_lesson_count`
    FROM `lesson_progress` lp
    WHERE lp.`status` = 'completed'
    GROUP BY lp.`enrolment_id`
) ps ON ps.`enrolment_id` = e.`id`
LEFT JOIN (
    SELECT
        qa.`enrolment_id`,
        MAX(CASE WHEN qa.`passed` = TRUE THEN 1 ELSE 0 END)
            AS `final_quiz_passed`,
        MAX(qa.`score_percentage`) AS `best_quiz_score_percentage`
    FROM `quiz_attempts` qa
    WHERE qa.`status` = 'submitted' AND qa.`enrolment_id` IS NOT NULL
    GROUP BY qa.`enrolment_id`
) qs ON qs.`enrolment_id` = e.`id`;

-- ---------------------------------------------------------------------------
-- CakePHP migration ledger
-- ---------------------------------------------------------------------------

CREATE TABLE `cake_migrations` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `version` BIGINT NOT NULL,
    `migration_name` VARCHAR(100) DEFAULT NULL,
    `plugin` VARCHAR(100) DEFAULT NULL,
    `start_time` TIMESTAMP NULL DEFAULT NULL,
    `end_time` TIMESTAMP NULL DEFAULT NULL,
    `breakpoint` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cake_migrations_version_plugin` (`version`, `plugin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cake_migrations` (
    `version`, `migration_name`, `plugin`, `start_time`, `end_time`, `breakpoint`
)
SELECT
    20260809000000, 'CreateUsers', NULL,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0
WHERE NOT EXISTS (
    SELECT 1 FROM `cake_migrations`
    WHERE `version` = 20260809000000 AND `plugin` IS NULL
);

INSERT INTO `cake_migrations` (
    `version`, `migration_name`, `plugin`, `start_time`, `end_time`, `breakpoint`
)
SELECT
    20260809220000, 'AddPasswordResetToUsers', NULL,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0
WHERE NOT EXISTS (
    SELECT 1 FROM `cake_migrations`
    WHERE `version` = 20260809220000 AND `plugin` IS NULL
);

INSERT INTO `cake_migrations` (
    `version`, `migration_name`, `plugin`, `start_time`, `end_time`, `breakpoint`
)
SELECT
    20260817010000, 'CreateCourseCatalogueForAnalytics', NULL,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0
WHERE NOT EXISTS (
    SELECT 1 FROM `cake_migrations`
    WHERE `version` = 20260817010000 AND `plugin` IS NULL
);

INSERT INTO `cake_migrations` (
    `version`, `migration_name`, `plugin`, `start_time`, `end_time`, `breakpoint`
)
SELECT
    20260817011000, 'CreateLearningProgressForAnalytics', NULL,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0
WHERE NOT EXISTS (
    SELECT 1 FROM `cake_migrations`
    WHERE `version` = 20260817011000 AND `plugin` IS NULL
);

INSERT INTO `cake_migrations` (
    `version`, `migration_name`, `plugin`, `start_time`, `end_time`, `breakpoint`
)
SELECT
    20230402063959, 'ContentBlocksMigration', 'ContentBlocks',
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0
WHERE NOT EXISTS (
    SELECT 1 FROM `cake_migrations`
    WHERE `version` = 20230402063959 AND `plugin` = 'ContentBlocks'
);

-- ---------------------------------------------------------------------------
-- Stable catalogue reference data (no users or learning history)
-- ---------------------------------------------------------------------------

INSERT INTO `course_categories`
    (`name`, `slug`, `description`, `display_order`, `is_active`)
VALUES
    ('Budgeting', 'budgeting', 'Planning income, spending and expenses.', 10, TRUE),
    ('Saving', 'saving', 'Saving habits, goals and emergency funds.', 20, TRUE),
    ('Superannuation', 'superannuation', 'Australian superannuation basics.', 30, TRUE),
    ('Investing', 'investing', 'Introductory long-term investing concepts.', 40, TRUE)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `display_order` = VALUES(`display_order`),
    `is_active` = VALUES(`is_active`);

INSERT INTO `audiences`
    (`name`, `slug`, `minimum_age`, `maximum_age`, `display_order`)
VALUES
    ('Kids', 'kids', 6, 12, 10),
    ('Teens', 'teens', 13, 17, 20),
    ('Parents and Families', 'parents-and-families', NULL, NULL, 30)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `minimum_age` = VALUES(`minimum_age`),
    `maximum_age` = VALUES(`maximum_age`),
    `display_order` = VALUES(`display_order`);

-- No user, course, lesson or quiz sample rows are inserted here. Use CakePHP
-- seeders for application content so passwords are always hashed and content
-- fixtures can evolve independently from the physical schema.

-- ============================================================
-- MONEY BASICS — FINAL QUIZ
-- ============================================================
--
-- US4.3 Quiz test data.
--
-- Rules:
-- - Course final quiz
-- - Single-choice questions only
-- - 100% required to pass
-- - Unlimited attempts
-- - Questions/options remain in a predictable order for testing
-- - Attempts are NOT seeded; the application creates them
-- ============================================================


-- ============================================================
-- QUIZ
-- ============================================================

INSERT INTO quizzes (
    course_id,
    title,
    slug,
    description,
    quiz_type,
    pass_percentage,
    maximum_attempts,
    shuffle_questions,
    shuffle_options,
    status,
    published_at
)
SELECT
    c.id,
    'Money Basics Knowledge Check',
    'money-basics-final-quiz',
    'Answer these three questions to test what you have learned in this course. You can take it as many times as you like.',
    'course_final',
    100.00,
    NULL,
    FALSE,
    FALSE,
    'published',
    CURRENT_TIMESTAMP
FROM courses c
WHERE c.slug = 'money-basics'
  AND c.status = 'published'
  AND NOT EXISTS (
    SELECT 1
    FROM quizzes q
    WHERE q.course_id = c.id
       OR q.slug = 'money-basics-final-quiz'
);


-- ============================================================
-- QUESTION 1
-- ============================================================

INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
SELECT
    q.id,
    'You earn $4,000 take-home per month. Using the 50/30/20 rule, how much should go towards savings and debt repayment?',
    'single_choice',
    1.00,
    '$4,000 × 20% = $800 for savings and debt repayment.',
    1,
    TRUE
FROM quizzes q
WHERE q.slug = 'money-basics-final-quiz'
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_questions qq
    WHERE qq.quiz_id = q.id
      AND qq.display_order = 1
);


-- Question 1 options

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    '$400',
    FALSE,
    NULL,
    1
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 1
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    '$800',
    TRUE,
    NULL,
    2
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 1
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 2
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    '$1,200',
    FALSE,
    NULL,
    3
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 1
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 3
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    '$2,000',
    FALSE,
    NULL,
    4
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 1
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 4
);


-- ============================================================
-- QUESTION 2
-- ============================================================

INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
SELECT
    q.id,
    'Which of these is a fixed expense?',
    'single_choice',
    1.00,
    'Rent is generally the same required payment each month, making it a fixed expense.',
    2,
    TRUE
FROM quizzes q
WHERE q.slug = 'money-basics-final-quiz'
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_questions qq
    WHERE qq.quiz_id = q.id
      AND qq.display_order = 2
);


-- Question 2 options

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Dining out on weekends',
    FALSE,
    NULL,
    1
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 2
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Your monthly rent payment',
    TRUE,
    NULL,
    2
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 2
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 2
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Buying new clothes',
    FALSE,
    NULL,
    3
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 2
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 3
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Entertainment spending',
    FALSE,
    NULL,
    4
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 2
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 4
);


-- ============================================================
-- QUESTION 3
-- ============================================================

INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
SELECT
    q.id,
    'Your budget should primarily be based on which income amount?',
    'single_choice',
    1.00,
    'Budget using the money that actually reaches your bank account — your take-home pay.',
    3,
    TRUE
FROM quizzes q
WHERE q.slug = 'money-basics-final-quiz'
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_questions qq
    WHERE qq.quiz_id = q.id
      AND qq.display_order = 3
);


-- Question 3 options

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Your gross pre-tax salary',
    FALSE,
    NULL,
    1
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 3
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Your take-home pay',
    TRUE,
    NULL,
    2
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 3
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 2
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Your yearly salary divided by 52',
    FALSE,
    NULL,
    3
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 3
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 3
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
SELECT
    qq.id,
    'Your employer superannuation contributions',
    FALSE,
    NULL,
    4
FROM quiz_questions qq
         INNER JOIN quizzes q
                    ON q.id = qq.quiz_id
WHERE q.slug = 'money-basics-final-quiz'
  AND qq.display_order = 3
  AND NOT EXISTS (
    SELECT 1
    FROM quiz_question_options qo
    WHERE qo.question_id = qq.id
      AND qo.display_order = 4
);
