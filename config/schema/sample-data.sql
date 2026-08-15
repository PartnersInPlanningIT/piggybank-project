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
VALUES (1, 'Beginner', 'beginner'),
       (2, 'Intermediate', 'intermediate'),
       (3, 'Advanced', 'advanced'),
       (4, 'Budgeting', 'budgeting'),
       (5, 'Saving', 'saving'),
       (6, 'Superannuation', 'superannuation'),
       (7, 'Investing', 'investing');

-- Insert courses (6 total)
INSERT INTO `courses` (`id`, `category_id`, `title`, `slug`, `short_description`, `difficulty`, `status`, `published_at`, `created_by`)
VALUES (1, 1, 'Budgeting 101', 'budgeting-101', 'Learn the basics of budgeting.', 'beginner', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (2, 2, 'Saving Strategies', 'saving-strategies', 'Advanced techniques for saving money.', 'intermediate', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (3, 3, 'Superannuation Simplified', 'superannuation-simplified', 'Everything you need to know about Super.', 'beginner', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (4, 4, 'Investing for the Future', 'investing-future', 'Long term wealth creation.', 'advanced', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (5, 1, 'Advanced Budgeting', 'advanced-budgeting', 'Take control of your finances.', 'advanced', 'published', NOW(), '550e8400-e29b-41d4-a716-446655440000'),
       (6, 4, 'Investing Basics', 'investing-basics', 'Introduction to investing.', 'beginner', 'draft', NULL, '550e8400-e29b-41d4-a716-446655440000');

-- Insert tag relations
INSERT INTO `courses_tags` (`course_id`, `tag_id`)
VALUES (1, 1), (1, 4), -- Budgeting 101: Beginner, Budgeting
       (2, 2), (2, 5), -- Saving Strategies: Intermediate, Saving
       (3, 1), (3, 6), -- Superannuation: Beginner, Superannuation
       (4, 3), (4, 7), -- Investing for Future: Advanced, Investing
       (5, 3), (5, 4); -- Advanced Budgeting: Advanced, Budgeting

-- Insert reviews
INSERT INTO `course_reviews` (`user_id`, `course_id`, `rating`, `review_text`, `status`)
VALUES ('550e8400-e29b-41d4-a716-446655440000', 1, 5, 'Great course!', 'published'),
       ('550e8400-e29b-41d4-a716-446655440000', 2, 4, 'Very helpful.', 'published');
