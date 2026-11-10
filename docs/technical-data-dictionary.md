# Database Data Dictionary

This data dictionary documents the 30 physical tables defined in `config/schema/piggy_bank_project.sql`. It records each column's SQL data type, key role, nullability and purpose. The application uses one `users` table for learners and administrators, distinguished by `role`. The separate SQL views `course_catalogue_summary` and `enrolment_progress_summary` are derived queries, not independent entities.

**Notation:** PK = primary key; FK = database-enforced foreign key; APP = association used by application logic but not declared as a SQL foreign key. A key label on more than one column can indicate a composite key; the complete column combination is shown below the table. `Yes` in the Nullable column means that SQL permits `NULL`. Unique constraints are listed below each table, including composite constraints. Timestamps and stored answer snapshots are retained because they support progress, auditability and historical quiz results.

## 1. users

Stores accounts for learners and administrators. The role column distinguishes the two roles.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `CHAR(36)` | PK | No | Unique record identifier. |
| `first_name` | `VARCHAR(128)` | — | No | User's given name. |
| `last_name` | `VARCHAR(128)` | — | No | User's family name. |
| `display_name` | `VARCHAR(128)` | — | Yes | Optional name shown in the interface. |
| `email` | `VARCHAR(254)` | — | No | Email address. |
| `password` | `VARCHAR(255)` | — | No | Hashed account password. |
| `role` | `VARCHAR(20)` | — | No | Account role, used to distinguish learners from administrators. |
| `status` | `VARCHAR(20)` | — | No | Current state of the record. |
| `phone` | `VARCHAR(32)` | — | Yes | Optional contact telephone number. |
| `avatar_path` | `VARCHAR(255)` | — | Yes | Path to the user's profile image. |
| `last_login_at` | `TIMESTAMP` | — | Yes | Date and time of the user's most recent login. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |
| `nonce` | `CHAR(128)` | — | Yes | Temporary account security token. |
| `nonce_expiry` | `TIMESTAMP` | — | Yes | Expiry time of the temporary security token. |
| `notification_emails` | `BOOLEAN` | — | No | Whether the user opted in to notification emails. |

**Unique constraint(s):** (`email`).

## 2. course_categories

Defines the category assigned to each course.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `name` | `VARCHAR(100)` | — | No | Display name. |
| `slug` | `VARCHAR(100)` | — | No | URL-friendly identifier. |
| `description` | `VARCHAR(500)` | — | Yes | Longer description of the record. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `is_active` | `BOOLEAN` | — | No | Whether the record is active. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`name`); (`slug`).

## 3. courses

Stores course catalogue entries and publication settings.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `category_id` | `BIGINT UNSIGNED` | FK | No | Category associated with the course. |
| `title` | `VARCHAR(180)` | — | No | Displayed title. |
| `slug` | `VARCHAR(191)` | — | No | URL-friendly identifier. |
| `short_description` | `VARCHAR(500)` | — | No | Brief course summary for catalogue display. |
| `description` | `TEXT` | — | Yes | Longer description of the record. |
| `difficulty` | `VARCHAR(20)` | — | No | Course difficulty level. |
| `is_free` | `BOOLEAN` | — | No | Whether the course is free of charge. |
| `status` | `VARCHAR(20)` | — | No | Publication state of the course. |
| `thumbnail_path` | `VARCHAR(255)` | — | Yes | Path to the course thumbnail image. |
| `icon_name` | `VARCHAR(100)` | — | Yes | Icon identifier used for course presentation. |
| `theme_colour` | `VARCHAR(20)` | — | Yes | Colour value used to style the course. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `published_at` | `TIMESTAMP` | — | Yes | Date and time the item was published. |
| `created_by` | `CHAR(36)` | FK | Yes | User who created the course. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`slug`).

**Database foreign keys:** (`category_id`) → `course_categories` (`id`); (`created_by`) → `users` (`id`).

## 4. audiences

Defines intended learner age groups for courses.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `name` | `VARCHAR(100)` | — | No | Display name. |
| `slug` | `VARCHAR(100)` | — | No | URL-friendly identifier. |
| `minimum_age` | `TINYINT UNSIGNED` | — | Yes | Lower age bound for the audience. |
| `maximum_age` | `TINYINT UNSIGNED` | — | Yes | Upper age bound for the audience. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`name`); (`slug`).

## 5. courses_audiences

Connects courses to their intended audiences (many-to-many).

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `course_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated course identifier. |
| `audience_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated audience identifier. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |

**Composite primary key:** `course_id`, `audience_id`.

**Database foreign keys:** (`course_id`) → `courses` (`id`); (`audience_id`) → `audiences` (`id`).

## 6. tags

Defines reusable course tags.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `name` | `VARCHAR(100)` | — | No | Display name. |
| `slug` | `VARCHAR(100)` | — | No | URL-friendly identifier. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`name`); (`slug`).

## 7. courses_tags

Connects courses to tags (many-to-many).

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `course_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated course identifier. |
| `tag_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated tag identifier. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |

**Composite primary key:** `course_id`, `tag_id`.

**Database foreign keys:** (`course_id`) → `courses` (`id`); (`tag_id`) → `tags` (`id`).

## 8. lessons

Stores ordered lessons within a course.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | No | Associated course identifier. |
| `title` | `VARCHAR(180)` | — | No | Displayed title. |
| `slug` | `VARCHAR(191)` | — | No | URL-friendly identifier. |
| `summary` | `VARCHAR(500)` | — | Yes | Short description of the lesson. |
| `estimated_minutes` | `SMALLINT UNSIGNED` | — | No | Estimated time needed to complete the lesson, in minutes. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `is_preview` | `BOOLEAN` | — | No | Whether the lesson can be previewed. |
| `status` | `VARCHAR(20)` | — | No | Publication state of the lesson. |
| `published_at` | `TIMESTAMP` | — | Yes | Date and time the item was published. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`course_id`, `slug`); (`course_id`, `display_order`); (`id`, `course_id`).

**Database foreign keys:** (`course_id`) → `courses` (`id`).

## 9. lesson_blocks

Stores ordered text or media blocks within a lesson.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `lesson_id` | `BIGINT UNSIGNED` | FK | No | Associated lesson identifier. |
| `block_type` | `VARCHAR(20)` | — | No | Kind of lesson content block. |
| `title` | `VARCHAR(180)` | — | Yes | Displayed title. |
| `body` | `LONGTEXT` | — | Yes | Text or rich content stored in the lesson block. |
| `media_url` | `VARCHAR(500)` | — | Yes | URL of linked media. |
| `media_alt_text` | `VARCHAR(255)` | — | Yes | Accessible alternative text for linked media. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`lesson_id`, `display_order`); (`id`, `lesson_id`).

**Database foreign keys:** (`lesson_id`) → `lessons` (`id`).

## 10. enrolments

Records a learner's association with a course and overall learning status.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `user_id` | `CHAR(36)` | FK | Yes | Associated user identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | No | Associated course identifier. |
| `status` | `VARCHAR(20)` | — | No | Current state of the course enrolment. |
| `enrolled_at` | `TIMESTAMP` | — | No | Date and time the enrolment was recorded. |
| `started_at` | `TIMESTAMP` | — | Yes | Date and time the activity started. |
| `last_accessed_at` | `TIMESTAMP` | — | Yes | Date and time the content was most recently accessed. |
| `completed_at` | `TIMESTAMP` | — | Yes | Date and time the activity was completed. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |
| `last_lesson_id` | `BIGINT UNSIGNED` | FK | Yes | Most recently accessed lesson for this enrolment. |

**Unique constraint(s):** (`user_id`, `course_id`); (`id`, `course_id`).

**Database foreign keys:** (`last_lesson_id`) → `lessons` (`id`); (`user_id`) → `users` (`id`); (`course_id`) → `courses` (`id`).

## 11. lesson_progress

Records progress and resume position for a lesson in an enrolment.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `enrolment_id` | `BIGINT UNSIGNED` | FK | No | Associated enrolment identifier. |
| `lesson_id` | `BIGINT UNSIGNED` | FK | No | Associated lesson identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | No | Associated course identifier. |
| `status` | `VARCHAR(20)` | — | No | Current state of the lesson within the enrolment. |
| `resume_block_id` | `BIGINT UNSIGNED` | FK | Yes | Content block at which the learner can resume. |
| `resume_offset_seconds` | `INT UNSIGNED` | — | No | Playback or activity offset, in seconds. |
| `started_at` | `TIMESTAMP` | — | Yes | Date and time the activity started. |
| `last_accessed_at` | `TIMESTAMP` | — | Yes | Date and time the content was most recently accessed. |
| `completed_at` | `TIMESTAMP` | — | Yes | Date and time the activity was completed. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`enrolment_id`, `lesson_id`).

**Database foreign keys:** (`enrolment_id`, `course_id`) → `enrolments` (`id`, `course_id`); (`lesson_id`, `course_id`) → `lessons` (`id`, `course_id`); (`resume_block_id`, `lesson_id`) → `lesson_blocks` (`id`, `lesson_id`).

## 12. course_bookmarks

Records courses bookmarked by users.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `user_id` | `CHAR(36)` | PK, FK | No | Associated user identifier. |
| `course_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated course identifier. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |

**Composite primary key:** `user_id`, `course_id`.

**Database foreign keys:** (`user_id`) → `users` (`id`); (`course_id`) → `courses` (`id`).

## 13. course_reviews

Stores a user's rating and review of a course, including an optional administrative reply.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `user_id` | `CHAR(36)` | FK | No | Associated user identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | No | Associated course identifier. |
| `rating` | `TINYINT UNSIGNED` | — | No | Numeric course rating. |
| `review_text` | `TEXT` | — | Yes | Written review submitted by the user. |
| `status` | `VARCHAR(20)` | — | No | Moderation or publication status of the review. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |
| `admin_reply` | `TEXT` | — | Yes | Optional administrative response to the review. |
| `replied_at` | `DATETIME` | — | Yes | Date and time a reply was sent. |

**Unique constraint(s):** (`user_id`, `course_id`).

**Database foreign keys:** (`user_id`) → `users` (`id`); (`course_id`) → `courses` (`id`).

## 14. quizzes

Defines assessable quizzes, including pass thresholds and publication settings.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | Yes | Associated course identifier. |
| `title` | `VARCHAR(180)` | — | No | Displayed title. |
| `slug` | `VARCHAR(191)` | — | No | URL-friendly identifier. |
| `description` | `VARCHAR(500)` | — | Yes | Short description of the quiz. |
| `quiz_type` | `VARCHAR(20)` | — | No | Classification of the quiz. |
| `pass_percentage` | `DECIMAL(5,2)` | — | Yes | Minimum score percentage required to pass. |
| `maximum_attempts` | `SMALLINT UNSIGNED` | — | Yes | Maximum number of permitted attempts. |
| `shuffle_questions` | `BOOLEAN` | — | No | Whether questions are shown in random order. |
| `shuffle_options` | `BOOLEAN` | — | No | Whether answer options are shown in random order. |
| `status` | `VARCHAR(20)` | — | No | Publication state of the quiz. |
| `published_at` | `TIMESTAMP` | — | Yes | Date and time the item was published. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`slug`); (`course_id`); (`id`, `course_id`).

**Database foreign keys:** (`course_id`) → `courses` (`id`).

## 15. quiz_questions

Defines the ordered questions belonging to a quiz.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `quiz_id` | `BIGINT UNSIGNED` | FK | No | Associated quiz identifier. |
| `prompt` | `TEXT` | — | No | Question text shown to the learner. |
| `question_type` | `VARCHAR(20)` | — | No | Format of the quiz question. |
| `points` | `DECIMAL(7,2)` | — | No | Maximum points available for the question. |
| `feedback` | `TEXT` | — | Yes | Feedback associated with the question. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `is_required` | `BOOLEAN` | — | No | Whether the question requires a response. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`quiz_id`, `display_order`); (`id`, `quiz_id`).

**Database foreign keys:** (`quiz_id`) → `quizzes` (`id`).

## 16. quiz_question_options

Defines the possible answers to a quiz question.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `question_id` | `BIGINT UNSIGNED` | FK | No | Associated question identifier. |
| `option_text` | `TEXT` | — | No | Text displayed for an answer option. |
| `is_correct` | `BOOLEAN` | — | No | Whether an option or response is correct. |
| `feedback` | `TEXT` | — | Yes | Feedback associated with the answer option. |
| `display_order` | `SMALLINT UNSIGNED` | — | No | Order of display within the parent collection. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`question_id`, `display_order`); (`id`, `question_id`).

**Database foreign keys:** (`question_id`) → `quiz_questions` (`id`).

## 17. quiz_attempts

Records a registered or anonymous attempt at a quiz and its outcome.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `quiz_id` | `BIGINT UNSIGNED` | FK | No | Associated quiz identifier. |
| `course_id` | `BIGINT UNSIGNED` | FK | Yes | Associated course identifier. |
| `enrolment_id` | `BIGINT UNSIGNED` | FK | Yes | Associated enrolment identifier. |
| `user_id` | `CHAR(36)` | FK | Yes | Associated user identifier. |
| `visitor_token` | `CHAR(36)` | — | Yes | Identifier for an anonymous quiz participant. |
| `attempt_number` | `SMALLINT UNSIGNED` | — | No | Sequence number of the participant's attempt. |
| `quiz_title_snapshot` | `VARCHAR(180)` | — | No | Quiz title copied at the time of the attempt. |
| `pass_percentage_snapshot` | `DECIMAL(5,2)` | — | Yes | Passing threshold copied at the time of the attempt. |
| `status` | `VARCHAR(20)` | — | No | Current state of the quiz attempt. |
| `question_count` | `SMALLINT UNSIGNED` | — | Yes | Number of questions in the attempt. |
| `correct_count` | `SMALLINT UNSIGNED` | — | Yes | Number of correctly answered questions. |
| `possible_points` | `DECIMAL(9,2)` | — | Yes | Maximum points available in the attempt. |
| `earned_points` | `DECIMAL(9,2)` | — | Yes | Points earned in the attempt. |
| `score_percentage` | `DECIMAL(5,2)` | — | Yes | Score expressed as a percentage. |
| `passed` | `BOOLEAN` | — | Yes | Whether the attempt met the passing threshold. |
| `started_at` | `TIMESTAMP` | — | No | Date and time the activity started. |
| `submitted_at` | `TIMESTAMP` | — | Yes | Date and time the response or attempt was submitted. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`id`, `quiz_id`); (`quiz_id`, `enrolment_id`, `attempt_number`); (`quiz_id`, `user_id`, `attempt_number`); (`quiz_id`, `visitor_token`, `attempt_number`).

**Database foreign keys:** (`quiz_id`) → `quizzes` (`id`); (`quiz_id`, `course_id`) → `quizzes` (`id`, `course_id`); (`enrolment_id`, `course_id`) → `enrolments` (`id`, `course_id`); (`user_id`) → `users` (`id`).

## 18. quiz_responses

Records the answer to one question in a quiz attempt, retaining a snapshot of question content.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `attempt_id` | `BIGINT UNSIGNED` | FK | No | Associated quiz attempt identifier. |
| `question_id` | `BIGINT UNSIGNED` | FK | No | Associated question identifier. |
| `quiz_id` | `BIGINT UNSIGNED` | FK | No | Associated quiz identifier. |
| `question_prompt_snapshot` | `TEXT` | — | No | Question prompt copied when the response was recorded. |
| `question_type_snapshot` | `VARCHAR(20)` | — | No | Question type copied when the response was recorded. |
| `correct_answer_snapshot` | `TEXT` | — | Yes | Correct answer copied when the response was recorded. |
| `answer_text` | `TEXT` | — | Yes | Free-text answer supplied by the learner. |
| `is_correct` | `BOOLEAN` | — | Yes | Whether an option or response is correct. |
| `points_awarded` | `DECIMAL(7,2)` | — | Yes | Points awarded for this response. |
| `feedback_snapshot` | `TEXT` | — | Yes | Feedback copied when the response was recorded. |
| `feedback_shown` | `BOOLEAN` | — | No | Whether feedback has been displayed to the learner. |
| `answered_at` | `TIMESTAMP` | — | Yes | Date and time the question was answered. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`attempt_id`, `question_id`); (`id`, `question_id`).

**Database foreign keys:** (`attempt_id`, `quiz_id`) → `quiz_attempts` (`id`, `quiz_id`); (`question_id`, `quiz_id`) → `quiz_questions` (`id`, `quiz_id`).

## 19. quiz_response_options

Stores selected options for a response and an answer snapshot.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `response_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated response identifier. |
| `option_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated answer-option identifier. |
| `question_id` | `BIGINT UNSIGNED` | FK | No | Associated question identifier. |
| `option_text_snapshot` | `TEXT` | — | No | Answer-option text copied when selected. |
| `was_correct_snapshot` | `BOOLEAN` | — | No | Option correctness copied when selected. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |

**Composite primary key:** `response_id`, `option_id`.

**Database foreign keys:** (`response_id`, `question_id`) → `quiz_responses` (`id`, `question_id`); (`option_id`, `question_id`) → `quiz_question_options` (`id`, `question_id`).

## 20. recommendation_quiz

Defines the separate course recommendation questionnaire.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `title` | `VARCHAR(180)` | — | No | Displayed title. |

## 21. recommendation_quiz_questions

Stores questions used by the recommendation questionnaire.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `quiz_id` | `BIGINT UNSIGNED` | FK | Yes | Recommendation questionnaire to which the question belongs. |
| `text` | `VARCHAR(180)` | — | No | Question text shown in the recommendation quiz. |

**Database foreign keys:** (`quiz_id`) → `recommendation_quiz` (`id`).

## 22. recommendation_quiz_question_options

Stores selectable answers to recommendation questions.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `option_id` | `BIGINT UNSIGNED` | PK | No | Identifier of the recommendation answer option; first component of its composite primary key. |
| `question_id` | `BIGINT UNSIGNED` | PK, FK | No | Question to which the recommendation answer option belongs. |
| `option_text` | `VARCHAR(180)` | — | No | Text displayed for an answer option. |

**Composite primary key:** `option_id`, `question_id`.

**Database foreign keys:** (`question_id`) → `recommendation_quiz_questions` (`id`).

## 23. recommendation_quiz_option_courses

Maps recommendation answers to suggested courses.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `option_id` | `BIGINT UNSIGNED` | PK, FK | No | Recommendation answer option that suggests the course. |
| `question_id` | `BIGINT UNSIGNED` | PK, FK | No | Recommendation question associated with the selected option. |
| `course_id` | `BIGINT UNSIGNED` | PK, FK | No | Associated course identifier. |

**Composite primary key:** `option_id`, `question_id`, `course_id`.

**Database foreign keys:** (`option_id`, `question_id`) → `recommendation_quiz_question_options` (`option_id`, `question_id`); (`question_id`) → `recommendation_quiz_questions` (`id`); (`course_id`) → `courses` (`id`).

## 24. certificates

Stores certificates issued for completed enrolments.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `enrolment_id` | `BIGINT UNSIGNED` | FK | No | Associated enrolment identifier. |
| `certificate_code` | `VARCHAR(64)` | — | No | Unique public code identifying the certificate. |
| `issued_at` | `TIMESTAMP` | — | No | Date and time the certificate was issued. |
| `revoked_at` | `TIMESTAMP` | — | Yes | Date and time the certificate was revoked, if applicable. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`enrolment_id`); (`certificate_code`).

**Database foreign keys:** (`enrolment_id`) → `enrolments` (`id`).

## 25. enquiries

Stores contact enquiries and any assignment or reply information.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Unique record identifier. |
| `user_id` | `CHAR(36)` | FK | Yes | Associated user identifier. |
| `full_name` | `VARCHAR(180)` | — | No | Name supplied by the person making the enquiry. |
| `email` | `VARCHAR(254)` | — | No | Email address supplied by the enquirer. |
| `subject` | `VARCHAR(180)` | — | No | Subject line supplied for the enquiry. |
| `message` | `TEXT` | — | No | Enquiry message supplied by the sender. |
| `status` | `VARCHAR(20)` | — | No | Handling state of the enquiry. |
| `assigned_admin_id` | `CHAR(36)` | FK | Yes | Administrator account assigned to the enquiry. |
| `resolved_at` | `TIMESTAMP` | — | Yes | Date and time the enquiry was resolved. |
| `confirmation_sent_at` | `TIMESTAMP` | — | Yes | Date and time an enquiry confirmation was sent. |
| `reply_subject` | `VARCHAR(255)` | — | Yes | Subject line of the reply. |
| `reply_message` | `TEXT` | — | Yes | Message body of the reply. |
| `reply_from_email` | `VARCHAR(254)` | — | Yes | Email address used as the reply sender. |
| `replied_at` | `TIMESTAMP` | — | Yes | Date and time a reply was sent. |
| `created` | `TIMESTAMP` | — | No | Date and time the record was created. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Database foreign keys:** (`user_id`) → `users` (`id`); (`assigned_admin_id`) → `users` (`id`).

## 26. notifications

Stores notification messages, targeting information, and sender context.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `CHAR(36)` | PK | No | Unique record identifier. |
| `sender_id` | `CHAR(36)` | APP | Yes | User account associated with sending the notification. |
| `title` | `VARCHAR(180)` | — | No | Displayed title. |
| `body` | `TEXT` | — | No | Notification message body. |
| `audience` | `VARCHAR(20)` | — | No | Target recipient group for the notification. |
| `audience_label` | `VARCHAR(255)` | — | No | Human-readable description of the target group. |
| `course_id` | `BIGINT UNSIGNED` | APP | Yes | Associated course identifier. |
| `recipient_count` | `INT` | — | No | Number of intended notification recipients. |
| `created` | `DATETIME` | — | No | Date and time the record was created. |
| `kind` | `VARCHAR(30)` | — | No | Notification event or message category. |
| `event_key` | `VARCHAR(190)` | — | Yes | Optional event identifier used to identify a notification event. |

**Unique constraint(s):** (`event_key`).

**Application-level association(s), not SQL FKs:** (`sender_id`) → `users` (`id`); (`course_id`) → `courses` (`id`).

## 27. notification_recipients

Stores per-user delivery and read status for notifications.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `INT` | PK | No | Unique record identifier. |
| `notification_id` | `CHAR(36)` | FK | No | Associated notification identifier. |
| `user_id` | `CHAR(36)` | APP | No | Associated user identifier. |
| `read_at` | `DATETIME` | — | Yes | Date and time the recipient read the notification. |
| `email_status` | `VARCHAR(20)` | — | No | Current email delivery state for this recipient. |
| `email_attempted_at` | `DATETIME` | — | Yes | Date and time email delivery was attempted. |

**Unique constraint(s):** (`notification_id`, `user_id`).

**Database foreign keys:** (`notification_id`) → `notifications` (`id`).

**Application-level association(s), not SQL FKs:** (`user_id`) → `users` (`id`).

## 28. notification_rate_limits

Tracks request counts within a notification-related rate-limit window.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `scope` | `VARCHAR(190)` | PK | No | Identifier of the rate-limited operation or audience. |
| `window_start` | `BIGINT` | — | No | Start of the rate-limit time window. |
| `attempts` | `INT` | — | No | Number of recorded attempts within the window. |

## 29. content_blocks

Stores editable site content managed through the content-blocks plugin.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `INT` | PK | No | Unique record identifier. |
| `parent` | `VARCHAR(128)` | — | No | Parent group or area for the editable content block. |
| `slug` | `VARCHAR(128)` | — | No | URL-friendly identifier. |
| `label` | `VARCHAR(255)` | — | No | Editor-facing name of the content block. |
| `description` | `VARCHAR(255)` | — | No | Editor-facing description of the content block. |
| `type` | `VARCHAR(32)` | — | No | Content-block value type. |
| `value` | `TEXT` | — | Yes | Current stored content value. |
| `previous_value` | `TEXT` | — | Yes | Previously stored content value. |
| `modified` | `TIMESTAMP` | — | No | Date and time the record was last modified. |

**Unique constraint(s):** (`slug`).

## 30. cake_migrations

Tracks schema migrations applied by CakePHP; this is a framework-maintenance table.

| Field | SQL type | Key | Nullable | Description |
|---|---|---|---|---|
| `id` | `INT` | PK | No | Unique record identifier. |
| `version` | `BIGINT` | — | No | Migration version identifier. |
| `migration_name` | `VARCHAR(100)` | — | Yes | Name of the applied migration. |
| `plugin` | `VARCHAR(100)` | — | Yes | Plugin that owns the migration, if any. |
| `start_time` | `TIMESTAMP` | — | Yes | Date and time the migration started. |
| `end_time` | `TIMESTAMP` | — | Yes | Date and time the migration finished. |
| `breakpoint` | `TINYINT(1)` | — | No | CakePHP migration breakpoint flag. |

**Unique constraint(s):** (`version`, `plugin`).

## Relationship and integrity notes

- `users.role` distinguishes learners from administrators. There are no separate learner or admin tables.
- A course belongs to one category and can have many lessons. A lesson can have many ordered content blocks.
- `courses_audiences` and `courses_tags` resolve the course–audience and course–tag many-to-many relationships.
- `enrolments` links users and courses, while `lesson_progress` records progress within an enrolment. The nullable `enrolments.user_id` allows an enrolment record to omit an account reference.
- `quizzes.course_id` is nullable and unique, so a course has at most one associated quiz and a quiz can exist without a course.
- `course_reviews` permits one review per user and course through a composite unique constraint.
- `certificates.enrolment_id` is unique, so an enrolment can have at most one certificate.
- A quiz attempt may belong to a registered user or an anonymous visitor. Question, answer and option snapshots preserve the content recorded at attempt time.
- The recommendation questionnaire is separate from course assessments; `recommendation_quiz_option_courses` maps its answers to suggested courses.
- `notifications.sender_id`, `notifications.course_id` and `notification_recipients.user_id` are application-level associations, not database-enforced foreign keys.
- `content_blocks` and `cake_migrations` support content administration and framework migration history; `notification_rate_limits` supports operational rate limiting.
