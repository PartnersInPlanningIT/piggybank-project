SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
START TRANSACTION;

UPDATE courses SET status='archived' WHERE slug='saving-smarter';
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
