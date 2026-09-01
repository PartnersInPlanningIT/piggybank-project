USE `team151_app`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';


-- ============================================================
-- CONSTANT TEST USER
-- ============================================================


INSERT INTO users (
    id,
    first_name,
    last_name,
    email,
    password,
    role,
    status
)
SELECT
    'd252a1e9-f84d-4776-8a9c-feb565b2356e',
    'Admin',
    'User',
    'admin@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'active'
    WHERE NOT EXISTS (
    SELECT 1
    FROM users
    WHERE id = 'd252a1e9-f84d-4776-8a9c-feb565b2356e'
       OR email = 'admin@gmail.com'
);


-- ============================================================
-- TAGS
-- ============================================================

INSERT INTO tags (name, slug)
SELECT 'Budgeting', 'budgeting'
    WHERE NOT EXISTS (
    SELECT 1 FROM tags WHERE slug = 'budgeting'
);

INSERT INTO tags (name, slug)
SELECT 'Saving', 'saving'
    WHERE NOT EXISTS (
    SELECT 1 FROM tags WHERE slug = 'saving'
);

INSERT INTO tags (name, slug)
SELECT 'Superannuation', 'superannuation'
    WHERE NOT EXISTS (
    SELECT 1 FROM tags WHERE slug = 'superannuation'
);

INSERT INTO tags (name, slug)
SELECT 'Investing', 'investing'
    WHERE NOT EXISTS (
    SELECT 1 FROM tags WHERE slug = 'investing'
);


-- ============================================================
-- ORIGINAL SAMPLE COURSES

-- ============================================================

-- Commenting out the original sample courses for now, as they are not needed for the current implementation. They can be uncommented and used if required in the future.

-- -- Budgeting 101
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Budgeting 101',
--     'budgeting-101',
--     'Learn the basics of budgeting.',
--     'published',
--     CURRENT_TIMESTAMP,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 1
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'budgeting-101'
-- );


-- -- Saving Strategies
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Saving Strategies',
--     'saving-strategies',
--     'Advanced techniques for saving money.',
--     'published',
--     CURRENT_TIMESTAMP,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 2
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'saving-strategies'
-- );


-- -- Superannuation Simplified
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Superannuation Simplified',
--     'superannuation-simplified',
--     'Everything you need to know about Super.',
--     'published',
--     CURRENT_TIMESTAMP,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 3
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'superannuation-simplified'
-- );


-- -- Investing for the Future
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Investing for the Future',
--     'investing-future',
--     'Long term wealth creation.',
--     'published',
--     CURRENT_TIMESTAMP,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 4
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'investing-future'
-- );


-- -- Advanced Budgeting
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Advanced Budgeting',
--     'advanced-budgeting',
--     'Take control of your finances.',
--     'published',
--     CURRENT_TIMESTAMP,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 1
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'advanced-budgeting'
-- );


-- -- Investing Basics
-- INSERT INTO courses (
--     category_id,
--     title,
--     slug,
--     short_description,
--     status,
--     published_at,
--     created_by
-- )
-- SELECT
--     cc.id,
--     'Investing Basics',
--     'investing-basics',
--     'Introduction to investing.',
--     'draft',
--     NULL,
--     'd252a1e9-f84d-4776-8a9c-feb565b2356e'
-- FROM course_categories cc
-- WHERE cc.id = 4
--   AND NOT EXISTS (
--     SELECT 1
--     FROM courses
--     WHERE slug = 'investing-basics'
-- );


-- ============================================================
-- ORIGINAL COURSE / TAG RELATIONS
-- ============================================================

INSERT INTO courses_tags (course_id, tag_id)
SELECT c.id, t.id
FROM courses c
         JOIN tags t ON t.slug = 'budgeting'
WHERE c.slug = 'budgeting-101'
  AND NOT EXISTS (
    SELECT 1
    FROM courses_tags ct
    WHERE ct.course_id = c.id
      AND ct.tag_id = t.id
);

INSERT INTO courses_tags (course_id, tag_id)
SELECT c.id, t.id
FROM courses c
         JOIN tags t ON t.slug = 'saving'
WHERE c.slug = 'saving-strategies'
  AND NOT EXISTS (
    SELECT 1
    FROM courses_tags ct
    WHERE ct.course_id = c.id
      AND ct.tag_id = t.id
);

INSERT INTO courses_tags (course_id, tag_id)
SELECT c.id, t.id
FROM courses c
         JOIN tags t ON t.slug = 'superannuation'
WHERE c.slug = 'superannuation-simplified'
  AND NOT EXISTS (
    SELECT 1
    FROM courses_tags ct
    WHERE ct.course_id = c.id
      AND ct.tag_id = t.id
);

INSERT INTO courses_tags (course_id, tag_id)
SELECT c.id, t.id
FROM courses c
         JOIN tags t ON t.slug = 'investing'
WHERE c.slug = 'investing-future'
  AND NOT EXISTS (
    SELECT 1
    FROM courses_tags ct
    WHERE ct.course_id = c.id
      AND ct.tag_id = t.id
);

INSERT INTO courses_tags (course_id, tag_id)
SELECT c.id, t.id
FROM courses c
         JOIN tags t ON t.slug = 'budgeting'
WHERE c.slug = 'advanced-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM courses_tags ct
    WHERE ct.course_id = c.id
      AND ct.tag_id = t.id
);


-- ============================================================
-- SAMPLE REVIEWS
-- ============================================================

INSERT INTO course_reviews (
    user_id,
    course_id,
    rating,
    review_text,
    status
)
SELECT
    'd252a1e9-f84d-4776-8a9c-feb565b2356e',
    c.id,
    5,
    'Great course!',
    'published'
FROM courses c
WHERE c.slug = 'budgeting-101'
  AND NOT EXISTS (
    SELECT 1
    FROM course_reviews cr
    WHERE cr.user_id = 'd252a1e9-f84d-4776-8a9c-feb565b2356e'
      AND cr.course_id = c.id
);


INSERT INTO course_reviews (
    user_id,
    course_id,
    rating,
    review_text,
    status
)
SELECT
    'd252a1e9-f84d-4776-8a9c-feb565b2356e',
    c.id,
    4,
    'Very helpful.',
    'published'
FROM courses c
WHERE c.slug = 'saving-strategies'
  AND NOT EXISTS (
    SELECT 1
    FROM course_reviews cr
    WHERE cr.user_id = 'd252a1e9-f84d-4776-8a9c-feb565b2356e'
      AND cr.course_id = c.id
);


-- ============================================================
-- COURSE 1 — MONEY BASICS
-- ============================================================

INSERT INTO courses (
    category_id,
    title,
    slug,
    short_description,
    description,
    difficulty,
    is_free,
    status,
    display_order
)
SELECT
    cc.id,
    'Money Basics',
    'money-basics',
    'Learn the fundamentals of saving, investing and superannuation.',
    'A simple introductory course covering key personal finance concepts.',
    'beginner',
    TRUE,
    'published',
    10
FROM course_categories cc
WHERE cc.slug = 'saving'
  AND NOT EXISTS (
    SELECT 1
    FROM courses
    WHERE slug = 'money-basics'
);


-- ============================================================
-- MONEY BASICS — LESSONS
-- ============================================================

INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Saving & Budgeting',
    'saving-and-budgeting',
    'Learn how budgeting can help you control spending and build savings.',
    10,
    1,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'money-basics'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'saving-and-budgeting'
);


INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Investing',
    'investing',
    'Understand the basic principles of investing for the future.',
    12,
    2,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'money-basics'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'investing'
);


INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Superannuation',
    'superannuation',
    'Learn the basics of superannuation and why it matters for your future.',
    10,
    3,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'money-basics'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'superannuation'
);


-- ============================================================
-- MONEY BASICS — LESSON 1 BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'Why budgeting matters',
    'A budget gives you a clear picture of where your money is going. It can help you plan for expenses, identify unnecessary spending and work towards savings goals.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    NULL,
    'A budget is a plan for how you will use your income before you spend it.',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'list',
    'Benefits of budgeting',
    '[
        "Understand your spending habits.",
        "Plan for upcoming expenses.",
        "Build regular saving habits.",
        "Reduce unnecessary spending."
    ]',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'steps',
    'Create a simple budget',
    '[
        "Calculate your regular income.",
        "List your essential expenses.",
        "Identify flexible spending.",
        "Set a realistic savings target."
    ]',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'comparison',
    'Needs vs wants',
    '{
        "left": {
            "title": "Needs",
            "body": "Essential expenses such as food, housing and transport."
        },
        "right": {
            "title": "Wants",
            "body": "Optional spending such as entertainment, dining out and non-essential purchases."
        }
    }',
    5
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- MONEY BASICS — LESSON 2 BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'What is investing?',
    'Investing involves putting money into assets with the expectation that they may increase in value or generate income over time.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    'Think long term',
    'Investing is generally intended to support longer-term financial goals rather than immediate spending.',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'list',
    'Common investment types',
    '[
        "Shares",
        "Exchange-traded funds",
        "Managed funds",
        "Bonds"
    ]',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'table',
    'Risk and return',
    '{
        "headers": [
            "Investment",
            "Typical consideration"
        ],
        "rows": [
            [
                "Shares",
                "Higher potential growth with greater price fluctuations."
            ],
            [
                "Bonds",
                "Generally lower volatility but potentially lower returns."
            ]
        ]
    }',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'example',
    NULL,
    'Someone who invests a small amount regularly may benefit from having more time for their investment to potentially grow.',
    5
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- MONEY BASICS — LESSON 3 BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'What is superannuation?',
    'Superannuation is a long-term savings system designed to help Australians save for retirement.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    NULL,
    'Your super can grow over many years through contributions and investment returns.',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'list',
    'Why super matters',
    '[
        "It supports long-term retirement planning.",
        "Employers generally make compulsory contributions.",
        "Your super is invested for your future."
    ]',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'example',
    NULL,
    'Regular contributions made throughout your working life can accumulate over many years.',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- MONEY BASICS — SAMPLE ENROLMENT / PROGRESS
-- ============================================================

INSERT INTO enrolments (
    user_id,
    course_id,
    status,
    enrolled_at,
    started_at,
    last_accessed_at
)
SELECT
    'd252a1e9-f84d-4776-8a9c-feb565b2356e',
    c.id,
    'in_progress',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
FROM courses c
WHERE c.slug = 'money-basics'
  AND NOT EXISTS (
    SELECT 1
    FROM enrolments e
    WHERE e.user_id = 'd252a1e9-f84d-4776-8a9c-feb565b2356e'
      AND e.course_id = c.id
);


INSERT INTO lesson_progress (
    enrolment_id,
    lesson_id,
    course_id,
    status,
    resume_offset_seconds,
    started_at,
    last_accessed_at,
    completed_at
)
SELECT
    e.id,
    l.id,
    c.id,

    CASE
        WHEN l.display_order = 1 THEN 'completed'
        WHEN l.display_order = 2 THEN 'in_progress'
        ELSE 'not_started'
        END,

    0,

    CASE
        WHEN l.display_order <= 2 THEN CURRENT_TIMESTAMP
        ELSE NULL
        END,

    CASE
        WHEN l.display_order <= 2 THEN CURRENT_TIMESTAMP
        ELSE NULL
        END,

    CASE
        WHEN l.display_order = 1 THEN CURRENT_TIMESTAMP
        ELSE NULL
        END

FROM enrolments e
         JOIN courses c
              ON c.id = e.course_id
         JOIN lessons l
              ON l.course_id = c.id

WHERE e.user_id = 'd252a1e9-f84d-4776-8a9c-feb565b2356e'
  AND c.slug = 'money-basics'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_progress lp
    WHERE lp.enrolment_id = e.id
      AND lp.lesson_id = l.id
);


-- ============================================================
-- COURSE 2 — SMART SAVING
-- ============================================================

INSERT INTO courses (
    category_id,
    title,
    slug,
    short_description,
    description,
    difficulty,
    is_free,
    status,
    display_order
)
SELECT
    cc.id,
    'Smart Saving',
    'smart-saving',
    'Build better saving habits and prepare for unexpected expenses.',
    'A practical beginner course focused on saving goals, emergency funds and consistent saving habits.',
    'beginner',
    TRUE,
    'published',
    20
FROM course_categories cc
WHERE cc.slug = 'saving'
  AND NOT EXISTS (
    SELECT 1
    FROM courses
    WHERE slug = 'smart-saving'
);


-- ============================================================
-- SMART SAVING — LESSONS
-- ============================================================

INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Building a Saving Habit',
    'building-a-saving-habit',
    'Learn how small and consistent saving habits can add up over time.',
    8,
    1,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'smart-saving'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'building-a-saving-habit'
);


INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Emergency Funds',
    'emergency-funds',
    'Understand why emergency funds matter and how to start building one.',
    9,
    2,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'smart-saving'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'emergency-funds'
);


INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Saving for Goals',
    'saving-for-goals',
    'Turn short-term and long-term goals into a simple savings plan.',
    10,
    3,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'smart-saving'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'saving-for-goals'
);


-- ============================================================
-- SMART SAVING — BUILDING A SAVING HABIT BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'Why consistency matters',
    'Saving does not need to start with a large amount. Regular contributions can help turn saving into a normal part of your routine.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'building-a-saving-habit'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    'Pay yourself first',
    'Move part of your income into savings before spending on non-essential purchases.',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'building-a-saving-habit'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'steps',
    'Start a saving routine',
    '[
        "Choose a realistic amount to save regularly.",
        "Set up an automatic transfer after payday.",
        "Keep savings separate from everyday spending.",
        "Review the amount after a few months."
    ]',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'building-a-saving-habit'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'example',
    'Small amounts add up',
    'Saving $20 each week may feel small, but over one year that adds up to more than $1,000 before interest.',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'building-a-saving-habit'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- SMART SAVING — EMERGENCY FUNDS BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'What is an emergency fund?',
    'An emergency fund is money kept aside for unexpected costs such as urgent repairs, medical expenses or a temporary loss of income.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'emergency-funds'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'list',
    'What an emergency fund can cover',
    '[
        "Unexpected car repairs.",
        "Urgent household expenses.",
        "Medical or dental costs.",
        "Essential expenses during a period without income."
    ]',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'emergency-funds'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'comparison',
    'Emergency vs planned expenses',
    '{
        "left": {
            "title": "Emergency expense",
            "body": "An unexpected essential cost that needs to be paid quickly."
        },
        "right": {
            "title": "Planned expense",
            "body": "A known future cost that can be included in your normal budget."
        }
    }',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'emergency-funds'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    NULL,
    'A common long-term target is enough savings to cover several months of essential living expenses.',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'emergency-funds'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- SMART SAVING — SAVING FOR GOALS BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'Give your savings a purpose',
    'Saving can be easier when the money is connected to a clear goal. A goal gives you a target amount and a reason to stay consistent.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'saving-for-goals'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'comparison',
    'Short-term vs long-term goals',
    '{
        "left": {
            "title": "Short-term",
            "body": "Goals you may want to reach soon, such as a new laptop, holiday or course fee."
        },
        "right": {
            "title": "Long-term",
            "body": "Goals that may take several years, such as a home deposit or retirement savings."
        }
    }',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'saving-for-goals'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'table',
    'Example saving targets',
    '{
        "headers": [
            "Goal",
            "Target",
            "Timeframe"
        ],
        "rows": [
            [
                "Laptop",
                "$1,200",
                "6 months"
            ],
            [
                "Holiday",
                "$2,400",
                "12 months"
            ],
            [
                "Emergency fund",
                "$5,000",
                "Longer term"
            ]
        ]
    }',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'saving-for-goals'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'steps',
    'Create a savings goal',
    '[
        "Choose what you are saving for.",
        "Set a target amount.",
        "Choose a realistic timeframe.",
        "Work out how much you need to save regularly.",
        "Review your progress and adjust when needed."
    ]',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'smart-saving'
  AND l.slug = 'saving-for-goals'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- COURSE 3 — SAVING SMARTER
--
-- No enrolment/progress intentionally seeded.
-- Useful for testing new enrolment behaviour.
-- ============================================================

INSERT INTO courses (
    category_id,
    title,
    slug,
    short_description,
    description,
    difficulty,
    is_free,
    status,
    display_order
)
SELECT
    cc.id,
    'Saving Smarter',
    'saving-smarter',
    'Build practical saving habits and learn how to prepare for financial goals.',
    'A beginner-friendly course covering saving goals, emergency funds and practical saving strategies.',
    'beginner',
    TRUE,
    'published',
    30
FROM course_categories cc
WHERE cc.slug = 'saving'
  AND NOT EXISTS (
    SELECT 1
    FROM courses
    WHERE slug = 'saving-smarter'
);


-- ============================================================
-- SAVING SMARTER — LESSONS
-- ============================================================

INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Setting a Savings Goal',
    'setting-a-savings-goal',
    'Learn how to turn something you want to achieve into a realistic savings target.',
    8,
    1,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'saving-smarter'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'setting-a-savings-goal'
);


INSERT INTO lessons (
    course_id,
    title,
    slug,
    summary,
    estimated_minutes,
    display_order,
    is_preview,
    status
)
SELECT
    c.id,
    'Building an Emergency Fund',
    'building-an-emergency-fund',
    'Understand why emergency savings matter and how to start building them.',
    10,
    2,
    FALSE,
    'published'
FROM courses c
WHERE c.slug = 'saving-smarter'
  AND NOT EXISTS (
    SELECT 1
    FROM lessons l
    WHERE l.course_id = c.id
      AND l.slug = 'building-an-emergency-fund'
);


-- ============================================================
-- SAVING SMARTER — LESSON 1 BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'Why saving goals help',
    'A clear savings goal gives your saving a purpose. Instead of simply trying to spend less, you know what you are working towards and how much you need.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'setting-a-savings-goal'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    NULL,
    'A useful savings goal identifies what you are saving for, how much you need and when you want to reach the goal.',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'setting-a-savings-goal'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'steps',
    'Create your savings goal',
    '[
        "Choose what you are saving for.",
        "Work out how much money you need.",
        "Choose a realistic target date.",
        "Calculate how much you need to save regularly."
    ]',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'setting-a-savings-goal'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'example',
    NULL,
    'If you want to save $600 over six months, you could aim to save about $100 each month.',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'setting-a-savings-goal'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- SAVING SMARTER — LESSON 2 BLOCKS
-- ============================================================

INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'text',
    'What is an emergency fund?',
    'An emergency fund is money set aside for unexpected costs. It can help reduce the need to borrow money when something unplanned happens.',
    1
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'building-an-emergency-fund'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'list',
    'What could an emergency fund help with?',
    '[
        "Unexpected medical expenses.",
        "Urgent repairs.",
        "Replacing an essential item.",
        "Temporary loss of income."
    ]',
    2
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'building-an-emergency-fund'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'key_concept',
    NULL,
    'You do not need to build a large emergency fund immediately. Starting with a smaller target and contributing regularly can make the goal more manageable.',
    3
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'building-an-emergency-fund'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


INSERT INTO lesson_blocks (
    lesson_id,
    block_type,
    title,
    body,
    display_order
)
SELECT
    l.id,
    'comparison',
    'Planned savings vs emergency savings',
    '{
        "left": {
            "title": "Planned savings",
            "body": "Money saved for something you expect, such as a holiday, device or future purchase."
        },
        "right": {
            "title": "Emergency savings",
            "body": "Money reserved for unexpected and important expenses."
        }
    }',
    4
FROM lessons l
         JOIN courses c ON c.id = l.course_id
WHERE c.slug = 'saving-smarter'
  AND l.slug = 'building-an-emergency-fund'
  AND NOT EXISTS (
    SELECT 1 FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- VERIFICATION
-- ============================================================

SELECT
    c.id,
    c.title,
    c.slug,
    c.status,
    COUNT(DISTINCT l.id) AS lesson_count
FROM courses c
         LEFT JOIN lessons l
                   ON l.course_id = c.id
GROUP BY
    c.id,
    c.title,
    c.slug,
    c.status
ORDER BY
    c.id;


SELECT
    c.title AS course,
    l.title AS lesson,
    l.display_order AS lesson_order,
    lb.block_type,
    lb.title AS block_title,
    lb.display_order AS block_order
FROM courses c
         JOIN lessons l
              ON l.course_id = c.id
         LEFT JOIN lesson_blocks lb
                   ON lb.lesson_id = l.id
WHERE c.slug IN (
                 'money-basics',
                 'smart-saving',
                 'saving-smarter'
    )
ORDER BY
    c.display_order,
    l.display_order,
    lb.display_order;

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


INSERT INTO courses_tags (
    course_id,
    tag_id
)
SELECT
    c.id,
    t.id
FROM courses c
         INNER JOIN tags t
WHERE
    (
        c.slug = 'money-basics'
            AND t.slug IN (
                           'budgeting',
                           'saving',
                           'superannuation',
                           'investing'
            )
        )
   OR
    (
        c.slug IN (
                   'smart-saving',
                   'saving-smarter'
            )
            AND t.slug = 'saving'
        )
    ON DUPLICATE KEY UPDATE
                         created = courses_tags.created;



-- ============================================================
-- SMART SAVING QUIZ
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
    'Smart Saving Knowledge Check',
    'smart-saving-final-quiz',
    'Answer these questions to test what you learned about saving habits, emergency funds and saving goals.',
    'course_final',
    100.00,
    NULL,
    0,
    0,
    'published',
    CURRENT_TIMESTAMP
FROM courses c
WHERE c.slug = 'smart-saving'
    ON DUPLICATE KEY UPDATE
                         title = VALUES(title),
                         slug = VALUES(slug),
                         description = VALUES(description),
                         quiz_type = VALUES(quiz_type),
                         pass_percentage = VALUES(pass_percentage),
                         maximum_attempts = VALUES(maximum_attempts),
                         shuffle_questions = VALUES(shuffle_questions),
                         shuffle_options = VALUES(shuffle_options),
                         status = VALUES(status),
                         published_at = COALESCE(
                         quizzes.published_at,
                         CURRENT_TIMESTAMP
                         );

SET @smart_saving_quiz_id = (
    SELECT q.id
    FROM quizzes q
    INNER JOIN courses c
        ON c.id = q.course_id
    WHERE c.slug = 'smart-saving'
    LIMIT 1
);

-- Question 1
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @smart_saving_quiz_id,
           'Which action is most likely to help you build a consistent saving habit?',
           'single_choice',
           1.00,
           'Automatically transferring a realistic amount to savings helps make saving regular and consistent.',
           1,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @smart_saving_question_1 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @smart_saving_quiz_id
      AND display_order = 1
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @smart_saving_question_1,
        'Save only when a large amount of money is left over',
        0,
        NULL,
        1
    ),
    (
        @smart_saving_question_1,
        'Automatically transfer a realistic amount each payday',
        1,
        NULL,
        2
    ),
    (
        @smart_saving_question_1,
        'Wait until the end of the year before saving',
        0,
        NULL,
        3
    ),
    (
        @smart_saving_question_1,
        'Use savings for regular everyday spending',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);

-- Question 2
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @smart_saving_quiz_id,
           'What is the main purpose of an emergency fund?',
           'single_choice',
           1.00,
           'An emergency fund helps cover unexpected and necessary expenses without relying immediately on debt.',
           2,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @smart_saving_question_2 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @smart_saving_quiz_id
      AND display_order = 2
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @smart_saving_question_2,
        'To pay for regular entertainment',
        0,
        NULL,
        1
    ),
    (
        @smart_saving_question_2,
        'To cover unexpected necessary expenses',
        1,
        NULL,
        2
    ),
    (
        @smart_saving_question_2,
        'To replace an everyday spending account',
        0,
        NULL,
        3
    ),
    (
        @smart_saving_question_2,
        'To purchase non-essential items every month',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);

-- Question 3
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @smart_saving_quiz_id,
           'Which saving goal is the clearest and easiest to plan for?',
           'single_choice',
           1.00,
           'A useful saving goal includes a specific amount, purpose and target date.',
           3,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @smart_saving_question_3 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @smart_saving_quiz_id
      AND display_order = 3
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @smart_saving_question_3,
        'Save more money sometime',
        0,
        NULL,
        1
    ),
    (
        @smart_saving_question_3,
        'Save whatever is left after spending',
        0,
        NULL,
        2
    ),
    (
        @smart_saving_question_3,
        'Save $1,200 for a laptop within 12 months',
        1,
        NULL,
        3
    ),
    (
        @smart_saving_question_3,
        'Buy something expensive in the future',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);



-- ============================================================
-- SAVING SMARTER QUIZ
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
    'Saving Smarter Knowledge Check',
    'saving-smarter-final-quiz',
    'Answer these questions to test what you learned about setting saving goals and building an emergency fund.',
    'course_final',
    100.00,
    NULL,
    0,
    0,
    'published',
    CURRENT_TIMESTAMP
FROM courses c
WHERE c.slug = 'saving-smarter'
    ON DUPLICATE KEY UPDATE
                         title = VALUES(title),
                         slug = VALUES(slug),
                         description = VALUES(description),
                         quiz_type = VALUES(quiz_type),
                         pass_percentage = VALUES(pass_percentage),
                         maximum_attempts = VALUES(maximum_attempts),
                         shuffle_questions = VALUES(shuffle_questions),
                         shuffle_options = VALUES(shuffle_options),
                         status = VALUES(status),
                         published_at = COALESCE(
                         quizzes.published_at,
                         CURRENT_TIMESTAMP
                         );

SET @saving_smarter_quiz_id = (
    SELECT q.id
    FROM quizzes q
    INNER JOIN courses c
        ON c.id = q.course_id
    WHERE c.slug = 'saving-smarter'
    LIMIT 1
);

-- Question 1
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @saving_smarter_quiz_id,
           'What information should a useful saving goal include?',
           'single_choice',
           1.00,
           'A clear saving goal identifies the amount needed, its purpose and when you want to achieve it.',
           1,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @saving_smarter_question_1 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @saving_smarter_quiz_id
      AND display_order = 1
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @saving_smarter_question_1,
        'Only the item you want to buy',
        0,
        NULL,
        1
    ),
    (
        @saving_smarter_question_1,
        'A specific amount, purpose and target date',
        1,
        NULL,
        2
    ),
    (
        @saving_smarter_question_1,
        'Only the amount currently in your account',
        0,
        NULL,
        3
    ),
    (
        @saving_smarter_question_1,
        'A list of everything you might want',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);

-- Question 2
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @saving_smarter_quiz_id,
           'Which expense would normally be appropriate to pay from an emergency fund?',
           'single_choice',
           1.00,
           'Emergency savings are intended for unexpected and necessary expenses, such as urgent repairs.',
           2,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @saving_smarter_question_2 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @saving_smarter_quiz_id
      AND display_order = 2
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @saving_smarter_question_2,
        'A planned holiday',
        0,
        NULL,
        1
    ),
    (
        @saving_smarter_question_2,
        'A new television on sale',
        0,
        NULL,
        2
    ),
    (
        @saving_smarter_question_2,
        'An unexpected urgent car repair',
        1,
        NULL,
        3
    ),
    (
        @saving_smarter_question_2,
        'A regular entertainment subscription',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);

-- Question 3
INSERT INTO quiz_questions (
    quiz_id,
    prompt,
    question_type,
    points,
    feedback,
    display_order,
    is_required
)
VALUES (
           @saving_smarter_quiz_id,
           'What is a practical way to begin building an emergency fund?',
           'single_choice',
           1.00,
           'Starting with a manageable target and making regular contributions helps emergency savings grow over time.',
           3,
           1
       )
    ON DUPLICATE KEY UPDATE
                         prompt = VALUES(prompt),
                         question_type = VALUES(question_type),
                         points = VALUES(points),
                         feedback = VALUES(feedback),
                         is_required = VALUES(is_required);

SET @saving_smarter_question_3 = (
    SELECT id
    FROM quiz_questions
    WHERE quiz_id = @saving_smarter_quiz_id
      AND display_order = 3
    LIMIT 1
);

INSERT INTO quiz_question_options (
    question_id,
    option_text,
    is_correct,
    feedback,
    display_order
)
VALUES
    (
        @saving_smarter_question_3,
        'Wait until you can save the full amount at once',
        0,
        NULL,
        1
    ),
    (
        @saving_smarter_question_3,
        'Borrow money to create the fund immediately',
        0,
        NULL,
        2
    ),
    (
        @saving_smarter_question_3,
        'Set a manageable target and contribute regularly',
        1,
        NULL,
        3
    ),
    (
        @saving_smarter_question_3,
        'Use the fund for regular weekly purchases',
        0,
        NULL,
        4
    )
    ON DUPLICATE KEY UPDATE
                         option_text = VALUES(option_text),
                         is_correct = VALUES(is_correct),
                         feedback = VALUES(feedback);

