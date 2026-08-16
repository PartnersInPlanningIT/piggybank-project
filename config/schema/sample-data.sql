-- Sample data for The Piggy Bank Project

-- Insert a test user
INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `status`)
VALUES ('550e8400-e29b-41d4-a716-446655440000', 'Admin', 'User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert categories
INSERT INTO `course_categories` (`id`, `name`, `slug`, `display_order`)
VALUES (1, 'Budgeting', 'budgeting', 1),
       (2, 'Saving', 'saving', 2),
       (3, 'Superannuation', 'superannuation', 3),
       (4, 'Investing', 'investing', 4);

-- Insert tags
INSERT INTO `tags` (`id`, `name`, `slug`)
VALUES (1, 'Budgeting', 'budgeting'),
       (2, 'Saving', 'saving'),
       (3, 'Superannuation', 'superannuation'),
       (4, 'Investing', 'investing');

-- Insert courses (6 total)
INSERT INTO `courses` (`id`, `category_id`, `title`, `slug`, `short_description`, `status`, `published_at`, `created_by`)
VALUES (1, 1, 'Budgeting 101', 'budgeting-101', 'Learn the basics of budgeting.', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (2, 2, 'Saving Strategies', 'saving-strategies', 'Advanced techniques for saving money.', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (3, 3, 'Superannuation Simplified', 'superannuation-simplified', 'Everything you need to know about Super.', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (4, 4, 'Investing for the Future', 'investing-future', 'Long term wealth creation.', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (5, 1, 'Advanced Budgeting', 'advanced-budgeting', 'Take control of your finances.', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (6, 4, 'Investing Basics', 'investing-basics', 'Introduction to investing.', 'draft', NULL, '550e8400-e29b-41d4-a716-446655440000');

-- Insert tag relations
INSERT INTO `courses_tags` (`course_id`, `tag_id`)
VALUES (1, 1), -- Budgeting 101: Budgeting
       (2, 2), -- Saving Strategies: Saving
       (3, 3), -- Superannuation: Superannuation
       (4, 4), -- Investing for Future: Investing
       (5, 31); -- Advanced Budgeting: Budgeting

-- Insert reviews
INSERT INTO `course_reviews` (`user_id`, `course_id`, `rating`, `review_text`, `status`)
VALUES ('550e8400-e29b-41d4-a716-446655440000', 1, 5, 'Great course!', 'published'),
       ('550e8400-e29b-41d4-a716-446655440000', 2, 4, 'Very helpful.', 'published');
