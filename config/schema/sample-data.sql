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
('retirement-support','finding-support-and-applying',2,'callout','Prepare to apply','Identify the payment or card, check the latest requirements and gather proof of identity, income and assets as relevant.');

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
