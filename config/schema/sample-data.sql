SET NAMES utf8mb4;
SET time_zone = '+00:00';
START TRANSACTION;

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
                   'smart-saving'
            )
            AND t.slug = 'saving'
        )
    ON DUPLICATE KEY UPDATE
                         created = courses_tags.created;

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

UPDATE courses SET display_order=10 WHERE slug='money-basics';
UPDATE courses SET display_order=30 WHERE slug='smart-saving';

CREATE TEMPORARY TABLE seed_courses (
 slug VARCHAR(191) PRIMARY KEY, category_slug VARCHAR(100), title VARCHAR(180),
 short_description VARCHAR(500), description TEXT, display_order SMALLINT UNSIGNED
);
INSERT INTO seed_courses VALUES
('budgeting-in-practice','budgeting','Budgeting in Practice','Make a budget you can use and adjust in everyday life.','Track income and expenses, prioritise needs, and build a practical budget.',20),
('investing-foundations','investing','Investing Foundations','Understand common investments and the risks behind them.','A plain-language introduction to cash, term deposits, shares and long-term investing.',40),
('funds-and-property','investing','Funds and Property','Explore managed funds, ETFs and property investing.','Compare diversified funds, exchange-traded funds and property, including their limitations.',50),
('understanding-superannuation','superannuation','Understanding Superannuation','Learn how super works and what to compare.','Explore super funds, contributions, insurance and beneficiary nominations.',60),
('retirement-support','superannuation','Retirement Support','Find your way around the Age Pension and concession cards.','An introduction to retirement payments, means tests and support pathways. Figures marked 2025 are historical, not current rates.',70);

INSERT INTO courses (category_id,title,slug,short_description,description,difficulty,is_free,status,display_order,published_at)
SELECT cc.id,s.title,s.slug,s.short_description,s.description,'beginner',1,'published',s.display_order,CURRENT_TIMESTAMP
FROM seed_courses s JOIN course_categories cc ON cc.slug=s.category_slug
WHERE NOT EXISTS (SELECT 1 FROM courses c WHERE c.slug=s.slug);

CREATE TEMPORARY TABLE seed_lessons (
 course_slug VARCHAR(191), slug VARCHAR(191), title VARCHAR(180),
 summary VARCHAR(500), minutes SMALLINT UNSIGNED, display_order SMALLINT UNSIGNED,
 PRIMARY KEY(course_slug,slug)
);
INSERT INTO seed_lessons VALUES
('budgeting-in-practice','know-your-income-and-expenses','Know Your Income and Expenses','Find out what comes in and what goes out.',8,1),
('budgeting-in-practice','needs-wants-and-priorities','Needs Wants and Priorities','Separate essentials from flexible spending.',8,2),
('budgeting-in-practice','build-your-budget','Build Your Budget','Turn what you have learned into a money plan.',10,3),
('budgeting-in-practice','track-and-adjust','Track and Adjust','Review your spending and revise your plan.',8,4),
('investing-foundations','why-people-invest','Why People Invest','Learn the purpose and time horizon of investing.',8,1),
('investing-foundations','cash-and-term-deposits','Cash and Term Deposits','Compare flexible savings with money held for a fixed term.',9,2),
('investing-foundations','shares-and-dividends','Shares and Dividends','Understand company ownership and uncertain returns.',10,3),
('investing-foundations','risk-and-long-term-thinking','Risk and Long-Term Thinking','Consider risk and consistency before making decisions.',9,4),
('funds-and-property','managed-funds','Managed Funds','See how pooled investments can provide diversification.',9,1),
('funds-and-property','exchange-traded-funds','Exchange-Traded Funds','Learn what an ETF is and how it differs from other funds.',9,2),
('funds-and-property','property-and-purpose','Property and Purpose','Compare a home with property held as an investment.',10,3),
('funds-and-property','alternatives-and-risks','Alternatives and Risks','Recognise complexity, fees and liquidity limitations.',9,4),
('understanding-superannuation','how-super-works','How Super Works','Understand the role of super in retirement saving.',8,1),
('understanding-superannuation','compare-super-funds','Compare Super Funds','Consider performance, fees, options and services.',10,2),
('understanding-superannuation','super-contributions','Super Contributions','Recognise different ways money can enter super.',10,3),
('understanding-superannuation','insurance-and-nominations','Insurance and Nominations','Review cover and beneficiary instructions.',9,4),
('retirement-support','age-pension-basics','Age Pension Basics','Understand the purpose of the Age Pension.',8,1),
('retirement-support','income-and-assets-tests','Income and Assets Tests','Learn why eligibility depends on personal circumstances.',9,2),
('retirement-support','concession-cards','Concession Cards','Compare common cards and possible benefits.',9,3),
('retirement-support','finding-support-and-applying','Finding Support and Applying','Find official guidance and prepare to apply.',8,4);

INSERT INTO lessons (course_id,title,slug,summary,estimated_minutes,display_order,is_preview,status,published_at)
SELECT c.id,s.title,s.slug,s.summary,s.minutes,s.display_order,0,'published',CURRENT_TIMESTAMP
FROM seed_lessons s JOIN courses c ON c.slug=s.course_slug
WHERE NOT EXISTS (SELECT 1 FROM lessons l WHERE l.course_id=c.id AND l.slug=s.slug);

CREATE TEMPORARY TABLE seed_blocks (
 course_slug VARCHAR(191), lesson_slug VARCHAR(191), display_order SMALLINT UNSIGNED,
 block_type VARCHAR(20), title VARCHAR(180), body LONGTEXT,
 PRIMARY KEY(course_slug,lesson_slug,display_order)
);
INSERT INTO seed_blocks VALUES
('budgeting-in-practice','know-your-income-and-expenses',1,'text','Start with income','Write down your income and how often you receive it. Include work, government payments and other regular sources. If it varies, use a realistic average.'),
('budgeting-in-practice','know-your-income-and-expenses',2,'callout','Find your spending','Look through recent bank statements and bills. Include regular costs, debt payments and occasional expenses on the same weekly or monthly basis.'),
('budgeting-in-practice','needs-wants-and-priorities',1,'text','What matters first','Needs are essentials such as housing, food and transport. Wants are flexible extras. Separating them helps you see where spending may change.'),
('budgeting-in-practice','needs-wants-and-priorities',2,'example','Everyday example','Rent and groceries are essential costs; a streaming subscription is usually optional. Review your own circumstances rather than copying another person''s budget.'),
('budgeting-in-practice','build-your-budget',1,'text','Make a money plan','Start with income, set aside essential bills, plan for other spending and choose a realistic saving amount. Base the plan on money you actually receive.'),
('budgeting-in-practice','build-your-budget',2,'callout','The 50 30 20 starting point','The savings module suggests 50 percent for needs, 30 percent for wants and 20 percent for saving or debt. It is an example, not a rule for everyone.'),
('budgeting-in-practice','track-and-adjust',1,'text','Watch what happens','Track spending through online banking, an app or a notebook. Look for forgotten subscriptions, bill timing and smaller costs that add up.'),
('budgeting-in-practice','track-and-adjust',2,'key_concept','Review monthly','Compare actual spending with the plan. Adjust unrealistic categories and prepare for upcoming bills. A useful budget can change with your life.'),
('investing-foundations','why-people-invest',1,'text','Investing has a purpose','Investing can support longer-term goals, but values can rise or fall. Begin with a goal, time frame and your ability to handle losses.'),
('investing-foundations','why-people-invest',2,'key_concept','Simple and steady','The source module favours a consistent long-term approach over promises of quick returns. Understand the product before committing money.'),
('investing-foundations','cash-and-term-deposits',1,'text','Cash in an account','A bank may pay interest on money held with it. The rate can change, so check the account terms rather than assuming it stays fixed.'),
('investing-foundations','cash-and-term-deposits',2,'text','A fixed term','A term deposit usually fixes the interest rate for an agreed period. Early access may involve notice, reduced interest or other conditions.'),
('investing-foundations','shares-and-dividends',1,'text','Owning part of a company','A share represents ownership in a company. Its price may rise, and it may pay dividends, but neither outcome is guaranteed.'),
('investing-foundations','shares-and-dividends',2,'callout','Consider uncertainty','Company performance, management, valuation and markets can affect a share. The future price and dividends are uncertain.'),
('investing-foundations','risk-and-long-term-thinking',1,'text','Match risk to your goal','Investments differ in volatility, access to money and potential return. Compare them against when you need the money and your tolerance for loss.'),
('investing-foundations','risk-and-long-term-thinking',2,'key_concept','Do not chase headlines','The module encourages looking at the larger plan instead of reacting to every headline. A long-term approach does not remove risk.'),
('funds-and-property','managed-funds',1,'text','One fund many assets','A managed fund pools investors'' money and invests under a manager. Depending on the fund, holdings may include shares, bonds or property.'),
('funds-and-property','managed-funds',2,'callout','Diversification still has risk','Holding multiple assets reduces reliance on one investment but does not prevent losses. Compare the fund''s holdings, risks and fees.'),
('funds-and-property','exchange-traded-funds',1,'text','How an ETF works','An exchange-traded fund is a fund bought and sold on a stock exchange. Its underlying holdings and strategy are important to understand.'),
('funds-and-property','exchange-traded-funds',2,'key_concept','Structure is not strategy','An ETF is not automatically an index fund and a managed fund is not automatically active. Read what the fund actually holds.'),
('funds-and-property','property-and-purpose',1,'text','A home and an investment differ','A home provides a place to live. An investment property is held in expectation of rent or capital growth and brings ongoing costs and responsibilities.'),
('funds-and-property','property-and-purpose',2,'callout','No automatic growth','Property prices do not always rise. Consider the reason for buying, ongoing costs, tenants, access to money and possible losses.'),
('funds-and-property','alternatives-and-risks',1,'text','Other assets','Alternative investments can include art, infrastructure or private equity. They may be complex and difficult to sell when money is needed.'),
('funds-and-property','alternatives-and-risks',2,'callout','Check before investing','Understand what you own, how returns may arise, what fees apply and how you could sell. Read disclosure material where provided.'),
('understanding-superannuation','how-super-works',1,'text','Saving for retirement','Super helps build retirement savings while working. Contributions are invested and the balance can change with returns, fees and contributions.'),
('understanding-superannuation','how-super-works',2,'key_concept','A long-term account','Super is generally intended for retirement rather than everyday spending. Access rules and personal circumstances matter.'),
('understanding-superannuation','compare-super-funds',1,'text','Look beyond one year','The module suggests comparing longer-term performance alongside fees and investment choices. Past performance does not promise future results.'),
('understanding-superannuation','compare-super-funds',2,'callout','What to compare','Review fees, investment options, insurance costs and cover, online access and services. Consider which features matter to you.'),
('understanding-superannuation','super-contributions',1,'text','Different ways to contribute','Employer payments are one source of super. The module also discusses salary sacrifice and personal contributions made before or after tax.'),
('understanding-superannuation','super-contributions',2,'callout','Rules can change','Tax treatment, caps and eligibility depend on current rules and personal circumstances. Check official guidance before acting.'),
('understanding-superannuation','insurance-and-nominations',1,'text','Cover inside super','Some funds offer death, total and permanent disability, or income protection insurance. Compare premiums, cover and exclusions.'),
('understanding-superannuation','insurance-and-nominations',2,'text','Keep instructions current','A beneficiary nomination tells the fund who you would like to receive a death benefit. Check its rules, validity and expiry.'),
('retirement-support','age-pension-basics',1,'text','What the Age Pension is','The Age Pension is a government payment that may support eligible older Australians. Eligibility and payment amounts depend on current rules.'),
('retirement-support','age-pension-basics',2,'callout','Historical 2025 figures','The source draft quotes $1,149 per fortnight for a single person and $866.10 each for a couple as of March 2025. These are historical examples, not current rates.'),
('retirement-support','income-and-assets-tests',1,'text','Two parts of a means test','The draft explains that income and assets are considered when assessing eligibility. Work, investments, super and property may affect an assessment.'),
('retirement-support','income-and-assets-tests',2,'example','Couples','For a couple, the assessment may consider both partners'' circumstances. Check official eligibility information rather than estimating from one figure.'),
('retirement-support','concession-cards',1,'text','Common cards','The drafts discuss the Low Income Health Care Card and Commonwealth Seniors Health Card. They have different eligibility rules and possible concessions.'),
('retirement-support','concession-cards',2,'callout','Historical 2025 information','The source drafts list income limits and medicine prices as of 2025. Treat these as historical and check current eligibility and benefits with Services Australia.'),
('retirement-support','finding-support-and-applying',1,'text','Where to check','Services Australia provides current payment and concession card information. Explore eligibility and applications through myGov, by phone or at a service centre.'),
('retirement-support','finding-support-and-applying',2,'callout','Prepare to apply','Identify the payment or card, check the latest requirements and gather proof of identity, income and assets as relevant.'),
('money-basics','superannuation',5,'callout','Super is invested retirement money','Super is a way to save for retirement, but it is invested rather than simply held as cash. Its value can change over time and access rules apply.'),
('smart-saving','building-a-saving-habit',5,'list','Make the habit easier','["Choose an amount you can manage regularly.","Arrange an automatic transfer after payday if it suits you.","Keep savings separate from everyday spending.","Review the amount when your circumstances change."]'),
('smart-saving','emergency-funds',5,'steps','Start your safety net','["Work out essential expenses.","Choose a small first target.","Set aside a manageable amount regularly.","Build gradually and review the target over time."]'),
('smart-saving','saving-for-goals',5,'example','Turn a goal into a routine','For a $1,200 goal over twelve months, the example target is $100 per month. If that is not affordable, adjust the amount, the timeframe or the goal.'),
('budgeting-in-practice','know-your-income-and-expenses',3,'list','Costs to include','["Housing and utilities","Groceries and transport","Debt repayments","Occasional costs such as repairs or school expenses"]'),
('budgeting-in-practice','know-your-income-and-expenses',4,'steps','Check the full picture','["Gather recent bank statements and bills.","Note each payment and how often it occurs.","Convert amounts to one weekly or monthly timeframe.","Allow for costs that do not arrive every month."]'),
('budgeting-in-practice','know-your-income-and-expenses',5,'example','When income varies','If earnings change from week to week, look across several pay periods before choosing a cautious planning figure. Avoid building the budget around an unusually high week.'),
('budgeting-in-practice','needs-wants-and-priorities',3,'comparison','Needs and wants','{"left":{"title":"Needs","body":"Costs required for daily living, such as rent, food and essential transport."},"right":{"title":"Wants","body":"Flexible choices such as entertainment, hobbies or optional subscriptions."}}'),
('budgeting-in-practice','needs-wants-and-priorities',4,'list','Plan for essentials first','["Housing and utilities","Food and essential transport","Required debt payments","Bills with a due date"]'),
('budgeting-in-practice','needs-wants-and-priorities',5,'callout','Your priorities are personal','A spending category may be essential for one household and optional for another. Use the needs and wants distinction to make a realistic plan, not to judge yourself.'),
('budgeting-in-practice','build-your-budget',3,'steps','Five steps to a workable budget','["Record income.","List regular and occasional expenses.","Separate needs from wants.","Choose a realistic saving goal.","Review and adjust each month."]'),
('budgeting-in-practice','build-your-budget',4,'table','Illustrative monthly plan','{"headers":["Category","Example amount"],"rows":[["Take-home income","$4,000"],["Needs","$2,000"],["Wants","$1,200"],["Saving and debt repayment","$800"]]}'),
('budgeting-in-practice','build-your-budget',5,'example','Change the plan when needed','If essential costs exceed the example allocation, adjust the other categories. The 50 30 20 split is a starting illustration, not a requirement.'),
('budgeting-in-practice','track-and-adjust',3,'table','Planned versus actual','{"headers":["Category","Planned","Actual"],"rows":[["Groceries","$400","$430"],["Transport","$160","$145"],["Entertainment","$120","$150"]]}'),
('budgeting-in-practice','track-and-adjust',4,'example','A forgotten subscription','A subscription that renews each month can be easy to miss. Adding it to the budget makes the next review more accurate.'),
('budgeting-in-practice','track-and-adjust',5,'steps','Review next month','["Compare planned and actual spending.","Find differences that matter.","Adjust categories or timing.","Check progress towards your goal."]'),
('investing-foundations','why-people-invest',3,'list','Start with a purpose','["Identify the goal.","Consider when the money may be needed.","Decide how much loss you could tolerate.","Understand the investment before choosing it."]'),
('investing-foundations','why-people-invest',4,'comparison','Saving and investing','{"left":{"title":"Saving","body":"Money set aside for shorter-term needs or ready access."},"right":{"title":"Investing","body":"Money placed in assets that may grow or produce income, with a risk of loss."}}'),
('investing-foundations','why-people-invest',5,'example','Match money to time','Money needed soon for an urgent expense serves a different purpose from money intended for a distant goal. The time frame helps shape the choice.'),
('investing-foundations','cash-and-term-deposits',3,'comparison','Access and rate','{"left":{"title":"Bank account","body":"Money may be easier to access, while the interest rate can change."},"right":{"title":"Term deposit","body":"Interest is generally fixed for a term, with conditions on early access."}}'),
('investing-foundations','cash-and-term-deposits',4,'table','Questions to compare','{"headers":["Feature","Cash account","Term deposit"],"rows":[["Interest rate","May change","Generally fixed for the term"],["Access","Check account conditions","Early access may be restricted"],["Timeframe","Flexible","Agreed term"]]}'),
('investing-foundations','cash-and-term-deposits',5,'example','Access before maturity','If money in a term deposit is needed early, the provider may require notice or reduce the interest paid. Check conditions before committing funds.'),
('investing-foundations','shares-and-dividends',3,'list','Two possible sources of return','["The share price may rise or fall.","A company may choose to pay dividends.","Neither a higher price nor a dividend is guaranteed."]'),
('investing-foundations','shares-and-dividends',4,'example','A slice of a company','Buying a share in a company such as BHP means holding a small ownership stake. The value of that stake can change with the company and the market.'),
('investing-foundations','shares-and-dividends',5,'comparison','Shares and deposits','{"left":{"title":"Share","body":"Company ownership with uncertain price and dividends."},"right":{"title":"Term deposit","body":"An agreed term and interest rate, subject to the provider conditions."}}'),
('investing-foundations','risk-and-long-term-thinking',3,'list','Risks to recognise','["Market values can fall.","A single company can perform poorly.","Money may not be available when needed.","Fees and costs reduce returns."]'),
('investing-foundations','risk-and-long-term-thinking',4,'example','A difficult headline','A market fall may feel alarming. Revisit the purpose and timeframe of the investment before making a decision based only on a headline.'),
('investing-foundations','risk-and-long-term-thinking',5,'steps','Review a possible investment','["State the goal and timeframe.","Explain how the product works.","Identify possible losses and access limits.","Check costs and whether the choice fits the plan."]'),
('funds-and-property','managed-funds',3,'list','What a fund may hold','["Shares in companies","Bonds or other fixed-interest assets","Property","A mix of several asset classes"]'),
('funds-and-property','managed-funds',4,'comparison','One share or many holdings','{"left":{"title":"Individual share","body":"Exposure to one company and its performance."},"right":{"title":"Managed fund","body":"A stake in a fund holding a group of assets according to its strategy."}}'),
('funds-and-property','managed-funds',5,'table','Check a managed fund','{"headers":["Question","Why it matters"],"rows":[["What does it hold?","Shows the investment mix"],["What are the fees?","Costs reduce returns"],["When can I withdraw?","Access may be limited"],["What are the risks?","Value can rise or fall"]]}'),
('funds-and-property','exchange-traded-funds',3,'comparison','Two fund structures','{"left":{"title":"ETF","body":"Bought and sold on a stock exchange, with a market price."},"right":{"title":"Other managed fund","body":"Often bought through a provider or platform rather than on an exchange."}}'),
('funds-and-property','exchange-traded-funds',4,'example','Similar objective, different access','An ETF and another managed fund could follow a similar group of shares. The route used to buy them can differ even when their broad objective is similar.'),
('funds-and-property','exchange-traded-funds',5,'list','Before choosing an ETF','["Check the assets and strategy.","Review fees and trading costs.","Understand price movements.","Read the product information and risks."]'),
('funds-and-property','property-and-purpose',3,'comparison','Home and investment property','{"left":{"title":"Home","body":"A place to live that may provide stability and control."},"right":{"title":"Investment property","body":"Held for possible rent or growth, with costs and responsibilities."}}'),
('funds-and-property','property-and-purpose',4,'list','Costs and responsibilities','["Purchase and selling costs","Maintenance and repairs","Rates, insurance and possible land tax","Tenant or vacancy management"]'),
('funds-and-property','property-and-purpose',5,'example','Property without owning a building','The old REIT draft describes buying into a trust that holds property assets. This differs from directly owning and managing an investment property.'),
('funds-and-property','alternatives-and-risks',3,'list','Examples in the module','["Art and other collectibles","Infrastructure assets","Private equity interests"]'),
('funds-and-property','alternatives-and-risks',4,'comparison','Ease of selling','{"left":{"title":"More liquid asset","body":"May have an established market, though its price can still change."},"right":{"title":"Less liquid asset","body":"May require time to find a buyer or may have withdrawal limits."}}'),
('funds-and-property','alternatives-and-risks',5,'steps','Understand the commitment','["Describe what the asset is.","Ask how it might produce a return.","Review fees and risks.","Check when and how it could be sold."]'),
('understanding-superannuation','how-super-works',3,'steps','How money moves through super','["Contributions enter a super fund.","The fund invests the money.","Returns, fees and further contributions affect the balance.","The savings are intended for retirement."]'),
('understanding-superannuation','how-super-works',4,'example','Contributions over time','Regular contributions throughout working life can build a balance over many years. Investment returns can vary, so growth is not guaranteed.'),
('understanding-superannuation','how-super-works',5,'callout','Check access rules','Super is not usually available for everyday spending. Access depends on the applicable rules and personal circumstances.'),
('understanding-superannuation','compare-super-funds',3,'table','Features to compare','{"headers":["Feature","What to look at"],"rows":[["Performance","Longer-term results in context"],["Fees","Ongoing and other costs"],["Investments","Available options and risks"],["Insurance","Cover, premiums and exclusions"]]}'),
('understanding-superannuation','compare-super-funds',4,'example','Two different funds','One fund might have lower fees while another offers different insurance or investment choices. Compare the whole package rather than one headline figure.'),
('understanding-superannuation','compare-super-funds',5,'key_concept','No single best fund','The suitable fund depends on needs, goals and circumstances. Past results alone do not show what will happen next.'),
('understanding-superannuation','super-contributions',3,'comparison','Before-tax and after-tax contributions','{"left":{"title":"Before tax","body":"Contributions such as salary sacrifice may receive different tax treatment."},"right":{"title":"After tax","body":"Personal money may be added after income tax has been paid."}}'),
('understanding-superannuation','super-contributions',4,'list','Types named in the module','["Employer contributions","Salary sacrifice","Personal contributions","Possible government incentives or downsizer contributions where eligible"]'),
('understanding-superannuation','super-contributions',5,'example','An extra contribution','An employer payment and a voluntary personal contribution both add to super, but their tax treatment and eligibility rules may differ.'),
('understanding-superannuation','insurance-and-nominations',3,'list','Common cover to compare','["Death cover","Total and permanent disability cover","Income protection cover"]'),
('understanding-superannuation','insurance-and-nominations',4,'comparison','Nomination duration','{"left":{"title":"Lapsing nomination","body":"May need renewal after its stated period."},"right":{"title":"Non-lapsing nomination","body":"May stay in place unless changed, subject to fund rules."}}'),
('understanding-superannuation','insurance-and-nominations',5,'steps','Review after a life change','["Check who is currently nominated.","Read the fund rules and expiry details.","Consider changes in family circumstances.","Update the nomination if appropriate."]'),
('retirement-support','age-pension-basics',3,'list','What may be considered','["Age and residence requirements","Income","Assets","Whether applying as a single person or part of a couple"]'),
('retirement-support','age-pension-basics',4,'comparison','Different retirement income sources','{"left":{"title":"Super","body":"Savings built during working life and invested for retirement."},"right":{"title":"Age Pension","body":"A government payment subject to eligibility and means testing."}}'),
('retirement-support','age-pension-basics',5,'example','Circumstances matter','Two people of the same age may have different eligibility or payment amounts because their income, assets and household circumstances differ.'),
('retirement-support','income-and-assets-tests',3,'comparison','Two tests','{"left":{"title":"Income test","body":"Looks at income sources under the relevant rules."},"right":{"title":"Assets test","body":"Looks at assets under the relevant rules."}}'),
('retirement-support','income-and-assets-tests',4,'list','Items mentioned in the drafts','["Work or investment income","Bank balances and shares","Investment property","Vehicles and other relevant assets"]'),
('retirement-support','income-and-assets-tests',5,'steps','Check your situation','["List income sources and assets.","Check current Services Australia rules.","Consider partner details where relevant.","Use an official assessment rather than an old example amount."]'),
('retirement-support','concession-cards',3,'comparison','Two cards in the drafts','{"left":{"title":"Low Income Health Care Card","body":"Uses its own income and residence requirements."},"right":{"title":"Commonwealth Seniors Health Card","body":"Has separate age, income and residence requirements."}}'),
('retirement-support','concession-cards',4,'list','Possible concessions','["Prescription medicine concessions","Health services where available","Utility or transport concessions that vary by location"]'),
('retirement-support','concession-cards',5,'steps','Find the relevant card','["Identify which card may apply.","Check current eligibility and limits.","Review available concessions in your location.","Prepare supporting information before applying."]'),
('retirement-support','finding-support-and-applying',3,'steps','Choose an application path','["Find the current payment or card page.","Check requirements and documents.","Apply through myGov, by phone or in person where available.","Follow up on requests for more information."]'),
('retirement-support','finding-support-and-applying',4,'list','Information to gather','["Proof of identity","Income information","Asset details where required","Other documents requested for the chosen payment or card"]'),
('retirement-support','finding-support-and-applying',5,'example','When you are unsure','If two cards seem relevant, compare their official eligibility pages before applying. An older draft cannot establish current eligibility.');

INSERT INTO lesson_blocks (lesson_id,block_type,title,body,display_order)
SELECT l.id,s.block_type,s.title,s.body,s.display_order
FROM seed_blocks s
JOIN courses c ON c.slug=s.course_slug
JOIN lessons l ON l.course_id=c.id AND l.slug=s.lesson_slug
WHERE NOT EXISTS (SELECT 1 FROM lesson_blocks b WHERE b.lesson_id=l.id AND b.display_order=s.display_order);

INSERT INTO quizzes (course_id,title,slug,description,quiz_type,pass_percentage,maximum_attempts,shuffle_questions,shuffle_options,status,published_at)
SELECT c.id,CONCAT(c.title,' Knowledge Check'),CONCAT(c.slug,'-final-quiz'),
'Check what you learned in this course.','course_final',100.00,NULL,0,0,'published',CURRENT_TIMESTAMP
FROM courses c JOIN seed_courses s ON s.slug=c.slug
WHERE NOT EXISTS (SELECT 1 FROM quizzes q WHERE q.course_id=c.id);

CREATE TEMPORARY TABLE seed_questions (
 course_slug VARCHAR(191), display_order SMALLINT UNSIGNED,
 prompt TEXT, feedback TEXT, PRIMARY KEY(course_slug,display_order)
);
INSERT INTO seed_questions VALUES
('budgeting-in-practice',1,'What should you record before making a budget?','Start with income and expenses so your plan reflects reality.'),
('budgeting-in-practice',2,'Which expense is usually a need rather than a want?','Housing is generally an essential expense.'),
('budgeting-in-practice',3,'What should you do when actual spending differs from your budget?','Review the difference and adjust your plan.'),
('investing-foundations',1,'What does buying a share usually mean?','A share is a piece of ownership in a company.'),
('investing-foundations',2,'Which product usually fixes its interest rate for a set term?','A term deposit typically fixes its rate for the agreed term.'),
('investing-foundations',3,'Which statement about investment returns is most accurate?','Investment values and dividends are not guaranteed.'),
('funds-and-property',1,'What is a main purpose of a managed fund?','A fund pools money to invest in assets.'),
('funds-and-property',2,'Where is an ETF commonly bought and sold?','ETFs trade on a stock exchange.'),
('funds-and-property',3,'What is an important consideration for investment property?','Holding property can involve costs, time and uncertain returns.'),
('understanding-superannuation',1,'What is the main purpose of superannuation?','Super is designed to help build savings for retirement.'),
('understanding-superannuation',2,'What should you compare when choosing a super fund?','Look at fees, choices, insurance and longer-term performance.'),
('understanding-superannuation',3,'Why review a beneficiary nomination?','Personal circumstances and nomination validity can change.'),
('retirement-support',1,'What can affect Age Pension eligibility?','Income and assets are assessed under current rules.'),
('retirement-support',2,'Which statement about concession cards is correct?','Different cards have different eligibility rules.'),
('retirement-support',3,'Where should you check current payment rates and eligibility?','Services Australia provides current official information.');

INSERT INTO quiz_questions (quiz_id,prompt,question_type,points,feedback,display_order,is_required)
SELECT q.id,s.prompt,'single_choice',1.00,s.feedback,s.display_order,1
FROM seed_questions s JOIN courses c ON c.slug=s.course_slug JOIN quizzes q ON q.course_id=c.id
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions qq WHERE qq.quiz_id=q.id AND qq.display_order=s.display_order);

CREATE TEMPORARY TABLE seed_options (
 course_slug VARCHAR(191), question_order SMALLINT UNSIGNED,
 display_order SMALLINT UNSIGNED, option_text TEXT, is_correct BOOLEAN,
 PRIMARY KEY(course_slug,question_order,display_order)
);
INSERT INTO seed_options VALUES
('budgeting-in-practice',1,1,'Only the expenses you remember',0),
('budgeting-in-practice',1,2,'Your income and regular and occasional expenses',1),
('budgeting-in-practice',1,3,'Only your savings target',0),
('budgeting-in-practice',1,4,'Only your largest bill',0),
('budgeting-in-practice',2,1,'A streaming subscription',0),
('budgeting-in-practice',2,2,'A weekend trip',0),
('budgeting-in-practice',2,3,'Rent or mortgage payments',1),
('budgeting-in-practice',2,4,'A new game',0),
('budgeting-in-practice',3,1,'Ignore the difference',0),
('budgeting-in-practice',3,2,'Stop tracking expenses',0),
('budgeting-in-practice',3,3,'Assume the budget can never change',0),
('budgeting-in-practice',3,4,'Review and adjust the plan',1),
('investing-foundations',1,1,'A guaranteed loan return',0),
('investing-foundations',1,2,'Ownership in a company',1),
('investing-foundations',1,3,'A term deposit',0),
('investing-foundations',1,4,'Ownership of a bank account',0),
('investing-foundations',2,1,'An ordinary variable-rate account',0),
('investing-foundations',2,2,'A company share',0),
('investing-foundations',2,3,'A term deposit',1),
('investing-foundations',2,4,'An investment property',0),
('investing-foundations',3,1,'All shares pay dividends',0),
('investing-foundations',3,2,'Prices can only rise',0),
('investing-foundations',3,3,'Returns are uncertain and values can fall',1),
('investing-foundations',3,4,'Long-term investments have no risk',0),
('funds-and-property',1,1,'To guarantee a profit',0),
('funds-and-property',1,2,'To remove all investment risk',0),
('funds-and-property',1,3,'To pool money and invest in assets',1),
('funds-and-property',1,4,'To avoid all fees',0),
('funds-and-property',2,1,'Only at a bank branch',0),
('funds-and-property',2,2,'On a stock exchange',1),
('funds-and-property',2,3,'Only through a property agent',0),
('funds-and-property',2,4,'Through an employer payroll',0),
('funds-and-property',3,1,'Prices always double',0),
('funds-and-property',3,2,'There are no holding costs',0),
('funds-and-property',3,3,'Tenants guarantee income',0),
('funds-and-property',3,4,'Costs and returns are uncertain',1),
('understanding-superannuation',1,1,'Everyday grocery spending',0),
('understanding-superannuation',1,2,'Short-term emergency spending',0),
('understanding-superannuation',1,3,'Building retirement savings',1),
('understanding-superannuation',1,4,'Guaranteeing investment returns',0),
('understanding-superannuation',2,1,'Only last year''s return',0),
('understanding-superannuation',2,2,'Only the fund name',0),
('understanding-superannuation',2,3,'Fees, options, insurance and longer-term performance',1),
('understanding-superannuation',2,4,'Only its advertising',0),
('understanding-superannuation',3,1,'It can never expire',0),
('understanding-superannuation',3,2,'Your circumstances or its validity may change',1),
('understanding-superannuation',3,3,'It replaces every will',0),
('understanding-superannuation',3,4,'It guarantees a larger balance',0),
('retirement-support',1,1,'Only a person''s postcode',0),
('retirement-support',1,2,'Only the year they retired',0),
('retirement-support',1,3,'Income and assets under current rules',1),
('retirement-support',1,4,'Only the size of their home',0),
('retirement-support',2,1,'All cards have identical rules',0),
('retirement-support',2,2,'Cards have different eligibility rules',1),
('retirement-support',2,3,'Anyone can receive every card',0),
('retirement-support',2,4,'The 2025 limits never change',0),
('retirement-support',3,1,'A 2025 draft alone',0),
('retirement-support',3,2,'A social media comment',0),
('retirement-support',3,3,'Services Australia',1),
('retirement-support',3,4,'An old advertisement',0);

INSERT INTO quiz_question_options (question_id,option_text,is_correct,display_order)
SELECT qq.id,s.option_text,s.is_correct,s.display_order
FROM seed_options s JOIN courses c ON c.slug=s.course_slug
JOIN quizzes q ON q.course_id=c.id
JOIN quiz_questions qq ON qq.quiz_id=q.id AND qq.display_order=s.question_order
WHERE NOT EXISTS (SELECT 1 FROM quiz_question_options qo WHERE qo.question_id=qq.id AND qo.display_order=s.display_order);

INSERT INTO courses_tags (course_id,tag_id)
SELECT c.id,t.id FROM courses c JOIN seed_courses s ON s.slug=c.slug
JOIN tags t ON t.slug=s.category_slug
WHERE NOT EXISTS (SELECT 1 FROM courses_tags ct WHERE ct.course_id=c.id AND ct.tag_id=t.id);

DROP TEMPORARY TABLE seed_options;
DROP TEMPORARY TABLE seed_questions;
DROP TEMPORARY TABLE seed_blocks;
DROP TEMPORARY TABLE seed_lessons;
DROP TEMPORARY TABLE seed_courses;
COMMIT;
