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
-- LESSON 1 BLOCKS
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
    '<p>A budget gives you a clear picture of where your money is going. It can help you plan for expenses, identify unnecessary spending and work towards savings goals.</p>',
    1
FROM lessons l
WHERE l.slug = 'saving-and-budgeting'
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
    'Key concept',
    '<p>A budget is a plan for how you will use your income before you spend it.</p>',
    2
FROM lessons l
WHERE l.slug = 'saving-and-budgeting'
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
    '<ul><li>Understand your spending habits.</li><li>Plan for upcoming expenses.</li><li>Build regular saving habits.</li><li>Reduce unnecessary spending.</li></ul>',
    3
FROM lessons l
WHERE l.slug = 'saving-and-budgeting'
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
    '<ol><li>Calculate your regular income.</li><li>List your essential expenses.</li><li>Identify flexible spending.</li><li>Set a realistic savings target.</li></ol>',
    4
FROM lessons l
WHERE l.slug = 'saving-and-budgeting'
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
    '<div class="comparison"><div><strong>Needs</strong><p>Essential expenses such as food, housing and transport.</p></div><div><strong>Wants</strong><p>Optional spending such as entertainment, dining out and non-essential purchases.</p></div></div>',
    5
FROM lessons l
WHERE l.slug = 'saving-and-budgeting'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- LESSON 2 BLOCKS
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
    '<p>Investing involves putting money into assets with the expectation that they may increase in value or generate income over time.</p>',
    1
FROM lessons l
WHERE l.slug = 'investing'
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
    '<p>Investing is generally intended to support longer-term financial goals rather than immediate spending.</p>',
    2
FROM lessons l
WHERE l.slug = 'investing'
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
    '<ul><li>Shares</li><li>Exchange-traded funds</li><li>Managed funds</li><li>Bonds</li></ul>',
    3
FROM lessons l
WHERE l.slug = 'investing'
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
    '<table><thead><tr><th>Investment</th><th>Typical consideration</th></tr></thead><tbody><tr><td>Shares</td><td>Higher potential growth with greater price fluctuations.</td></tr><tr><td>Bonds</td><td>Generally lower volatility but potentially lower returns.</td></tr></tbody></table>',
    4
FROM lessons l
WHERE l.slug = 'investing'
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
    'A simple example',
    '<p>Someone who invests a small amount regularly may benefit from having more time for their investment to potentially grow.</p>',
    5
FROM lessons l
WHERE l.slug = 'investing'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 5
);


-- ============================================================
-- LESSON 3 BLOCKS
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
    '<p>Superannuation is a long-term savings system designed to help Australians save for retirement.</p>',
    1
FROM lessons l
WHERE l.slug = 'superannuation'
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
    'Key concept',
    '<p>Your super can grow over many years through contributions and investment returns.</p>',
    2
FROM lessons l
WHERE l.slug = 'superannuation'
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
    '<ul><li>It supports long-term retirement planning.</li><li>Employers generally make compulsory contributions.</li><li>Your super is invested for your future.</li></ul>',
    3
FROM lessons l
WHERE l.slug = 'superannuation'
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
    'A simple example',
    '<p>Regular contributions made throughout your working life can accumulate over many years.</p>',
    4
FROM lessons l
WHERE l.slug = 'superannuation'
  AND NOT EXISTS (
    SELECT 1
    FROM lesson_blocks lb
    WHERE lb.lesson_id = l.id
      AND lb.display_order = 4
);



// TEST PROGRESS

INSERT INTO enrolments (
    user_id,
    course_id,
    status,
    started_at,
    last_accessed_at
)
SELECT
    'd252a1e9-f84d-4776-8a9c-feb565b2356e',
    c.id,
    'in_progress',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
FROM courses c
WHERE c.slug = 'money-basics';

INSERT INTO lesson_progress (
    enrolment_id,
    lesson_id,
    course_id,
    status,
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
  AND c.slug = 'money-basics';
