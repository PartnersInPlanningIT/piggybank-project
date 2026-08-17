USE `piggy_bank_project`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';


-- ============================================================
-- SAMPLE COURSE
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
    FROM courses c
    WHERE c.slug = 'money-basics'
);


-- ============================================================
-- LESSON 1 — SAVING & BUDGETING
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


-- ============================================================
-- LESSON 2 — INVESTING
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


-- ============================================================
-- LESSON 3 — SUPERANNUATION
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
-- LESSON 1 BLOCKS — SAVING & BUDGETING
-- ============================================================

-- TEXT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


-- KEY CONCEPT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


-- LIST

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


-- STEPS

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- COMPARISON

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- LESSON 2 BLOCKS — INVESTING
-- ============================================================

-- TEXT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


-- KEY CONCEPT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


-- LIST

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


-- TABLE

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- EXAMPLE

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- LESSON 3 BLOCKS — SUPERANNUATION
-- ============================================================

-- TEXT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 1
);


-- KEY CONCEPT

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 2
);


-- LIST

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 3
);


-- EXAMPLE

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
         INNER JOIN courses c
                    ON c.id = l.course_id
WHERE c.slug = 'money-basics'
  AND l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);


-- ============================================================
-- TEST PROGRESS
-- ============================================================

-- Create test enrolment only if it does not already exist.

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


-- Create initial lesson progress only if it does not already exist.
--
-- Lesson 1 = completed
-- Lesson 2 = in_progress
-- Lesson 3 = not_started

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

         INNER JOIN courses c
                    ON c.id = e.course_id

         INNER JOIN lessons l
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
-- OPTIONAL VERIFICATION QUERY
-- ============================================================

SELECT
    l.title AS lesson,
    lb.block_type,
    lb.title,
    lb.body
FROM lesson_blocks lb

         INNER JOIN lessons l
                    ON l.id = lb.lesson_id

         INNER JOIN courses c
                    ON c.id = l.course_id

WHERE c.slug = 'money-basics'

ORDER BY
    l.display_order,
    lb.display_order;
