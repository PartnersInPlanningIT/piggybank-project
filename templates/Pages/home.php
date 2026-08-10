<?php
$this->assign('title', 'The Piggy Bank Project');

$TEAL = '#00C0B8';
$TEAL_DARK = '#009E97';
?>

<!-- HERO -->
<section style="max-width: 1140px; margin: 0 auto; padding: 64px 24px 48px; display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center" class="hero-grid">
    <div>
        <div style="display: inline-block; background: #E0F7F6; color: <?= $TEAL_DARK ?>; font-size: 13px; font-weight: 600; letter-spacing: 0.06em; padding: 5px 14px; border-radius: 20px; margin-bottom: 24px; text-transform: uppercase;">
            Free financial education
        </div>
        <h1 style="font-size: clamp(38px, 5vw, 58px); font-weight: 700; line-height: 1.1; margin: 0 0 20px; letter-spacing: -0.02em;">
            Learn money
            <em style="font-family: 'Fraunces', serif; font-style: italic; font-weight: 400; color: <?= $TEAL ?>;">skills for life.</em>
        </h1>
        <p style="font-size: 18px; line-height: 1.65; color: #4B5563; margin: 0 0 32px; max-width: 480px;">
            Fun, practical online courses that help kids, teens and families build confidence with money.
        </p>
        <div style="display: flex; gap: 12px; margin-bottom: 48px; flex-wrap: wrap;">
            <?= $this->Html->link('Explore courses', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn', 'style' => 'background: ' . $TEAL . '; border: none; border-radius: 10px; padding: 14px 28px; font-size: 16px; font-weight: 600; color: white; cursor: pointer; box-shadow: 0 4px 16px ' . $TEAL . '44;']) ?>
            <?= $this->Html->link('Start learning', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn', 'style' => 'background: white; border: 2px solid #E5E7EB; border-radius: 10px; padding: 14px 28px; font-size: 16px; font-weight: 600; color: #1C1C2E; cursor: pointer;']) ?>
        </div>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
            <div style="background: #F9FAFB; border-radius: 12px; padding: 16px 14px; border: 1px solid #F0F0F0">
                <div style="font-size: 22px; margin-bottom: 6px;">🖥️</div>
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #1C1C2E">Interactive lessons</div>
                <div style="font-size: 13px; color: #6B7280; line-height: 1.4">Engaging and age-appropriate content</div>
            </div>
            <div style="background: #F9FAFB; border-radius: 12px; padding: 16px 14px; border: 1px solid #F0F0F0">
                <div style="font-size: 22px; margin-bottom: 6px;">🛠️</div>
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #1C1C2E">Real-world skills</div>
                <div style="font-size: 13px; color: #6B7280; line-height: 1.4">Practical tools for everyday life</div>
            </div>
            <div style="background: #F9FAFB; border-radius: 12px; padding: 16px 14px; border: 1px solid #F0F0F0">
                <div style="font-size: 22px; margin-bottom: 6px;">🏅</div>
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #1C1C2E">Certificates</div>
                <div style="font-size: 13px; color: #6B7280; line-height: 1.4">Earn achievements as you learn</div>
            </div>
        </div>
    </div>
    <div style="position: relative">
        <div style="border-radius: 20px; overflow: hidden; background: #E0F7F6; aspect-ratio: 4/3;">
            <?= $this->Html->image('piggy-bank.jpg', ['alt' => 'Child putting coins into a piggy bank, learning to save', 'style' => 'width: 100%; height: 100%; object-fit: cover; display: block;']) ?>
        </div>
        <!-- floating badge -->
        <div style="position: absolute; bottom: -16px; left: -16px; background: white; border-radius: 14px; padding: 14px 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.12); display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #E0F7F6; display: flex; align-items: center; justify-content: center; font-size: 24px;">💰</div>
            <div>
                <div style="font-weight: 700; font-size: 18px; color: <?= $TEAL ?>; line-height: 1;">100%</div>
                <div style="font-size: 13px; color: #6B7280; margin-top: 2px;">Always free</div>
            </div>
        </div>
        <div style="position: absolute; top: -16px; right: -16px; background: white; border-radius: 14px; padding: 14px 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.12); display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #E0F7F6; display: flex; align-items: center; justify-content: center; font-size: 24px;">💎</div>
            <div>
                <div style="font-weight: 700; font-size: 18px; color: <?= $TEAL ?>; line-height: 1;">Premium</div>
                <div style="font-size: 13px; color: #6B7280; margin-top: 2px;">Learning content</div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<section style="border-top: 1px solid #E5E7EB; border-bottom: 1px solid #E5E7EB; background: #FAFAFA">
    <div style="max-width: 1140px; margin: 0 auto; padding: 24px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 0;">
        <div style="text-align: center; padding: 8px 0; border-right: 1px solid #E5E7EB;">
            <div style="font-size: 26px; font-weight: 700; color: #1C1C2E; letter-spacing: -0.02em;">4</div>
            <div style="font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px;">Core Modules</div>
        </div>
        <div style="text-align: center; padding: 8px 0; border-right: 1px solid #E5E7EB;">
            <div style="font-size: 26px; font-weight: 700; color: #1C1C2E; letter-spacing: -0.02em;">24</div>
            <div style="font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px;">Lessons</div>
        </div>
        <div style="text-align: center; padding: 8px 0; border-right: 1px solid #E5E7EB;">
            <div style="font-size: 26px; font-weight: 700; color: #1C1C2E; letter-spacing: -0.02em;">100%</div>
            <div style="font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px;">Free Access</div>
        </div>
        <div style="text-align: center; padding: 8px 0;">
            <div style="font-size: 26px; font-weight: 700; color: #1C1C2E; letter-spacing: -0.02em;">2026</div>
            <div style="font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px;">Launched</div>
        </div>
    </div>
</section>

<!-- WHAT YOU'LL LEARN -->
<section style="max-width: 1140px; margin: 0 auto; padding: 80px 24px;">
    <div style="margin-bottom: 56px;">
        <div style="display: inline-block; background: #E0F7F6; color: <?= $TEAL_DARK ?>; font-size: 13px; font-weight: 600; letter-spacing: 0.06em; padding: 5px 14px; border-radius: 20px; margin-bottom: 16px; text-transform: uppercase;">
            Curriculum
        </div>
        <h2 style="font-size: clamp(28px, 3.5vw, 40px); font-weight: 700; letter-spacing: -0.02em; margin: 0 0 10px;">What you'll learn</h2>
        <p style="font-size: 18px; color: #6B7280; margin: 0;">Four essential modules.
            <em style="font-family: 'Fraunces', serif; font-style: italic; color: <?= $TEAL ?>;">Real life skills.</em>
        </p>
    </div>
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="modules-grid">
        <div style="background: #FAFAFA; border: 1px solid #F0F0F0; border-radius: 16px; padding: 32px 24px; position: relative;">
            <div style="position: absolute; top: 20px; right: 20px; width: 32px; height: 32px; background: <?= $TEAL ?>; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                1
            </div>
            <div style="margin-bottom: 20px;">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <rect x="10" y="14" width="44" height="36" rx="4" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="10" y1="26" x2="54" y2="26" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="22" y1="14" x2="22" y2="26" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="42" y1="14" x2="42" y2="26" stroke="#1C1C2E" stroke-width="2.5" />
                    <rect x="18" y="32" width="10" height="8" rx="2" fill="<?= $TEAL ?>" opacity="0.7" />
                    <rect x="36" y="32" width="10" height="8" rx="2" stroke="#1C1C2E" stroke-width="2" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em;">Budgeting</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.6;">Understand needs vs. wants and plan with confidence.</p>
        </div>
        <div style="background: #FAFAFA; border: 1px solid #F0F0F0; border-radius: 16px; padding: 32px 24px; position: relative;">
            <div style="position: absolute; top: 20px; right: 20px; width: 32px; height: 32px; background: <?= $TEAL ?>; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                2
            </div>
            <div style="margin-bottom: 20px;">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <ellipse cx="32" cy="36" rx="16" ry="12" stroke="#1C1C2E" stroke-width="2.5" />
                    <ellipse cx="22" cy="31" rx="6" ry="4.5" stroke="#1C1C2E" stroke-width="2" />
                    <circle cx="34" cy="27" r="4" stroke="#1C1C2E" stroke-width="2" />
                    <line x1="32" y1="16" x2="32" y2="22" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" />
                    <line x1="46" y1="36" x2="50" y2="36" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="18" y1="36" x2="18" y2="44" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="46" y1="36" x2="46" y2="44" stroke="#1C1C2E" stroke-width="2.5" />
                    <circle cx="34" cy="27" r="1.5" fill="<?= $TEAL ?>" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em;">Saving</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.6;">Build saving habits and watch your money grow.</p>
        </div>
        <div style="background: #FAFAFA; border: 1px solid #F0F0F0; border-radius: 16px; padding: 32px 24px; position: relative;">
            <div style="position: absolute; top: 20px; right: 20px; width: 32px; height: 32px; background: <?= $TEAL ?>; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                3
            </div>
            <div style="margin-bottom: 20px;">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <path d="M16 18h6l8 20h16" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M24 22h20l-3 12H22l2-12z" stroke="#1C1C2E" stroke-width="2.5" stroke-linejoin="round" />
                    <circle cx="28" cy="46" r="3" stroke="#1C1C2E" stroke-width="2.5" />
                    <circle cx="42" cy="46" r="3" stroke="#1C1C2E" stroke-width="2.5" />
                    <path d="M32 22l-2 8" stroke="<?= $TEAL ?>" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em;">Smart Spending</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.6;">Make thoughtful choices and get the best value.</p>
        </div>
        <div style="background: #FAFAFA; border: 1px solid #F0F0F0; border-radius: 16px; padding: 32px 24px; position: relative;">
            <div style="position: absolute; top: 20px; right: 20px; width: 32px; height: 32px; background: <?= $TEAL ?>; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                4
            </div>
            <div style="margin-bottom: 20px;">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="18" stroke="#1C1C2E" stroke-width="2.5" />
                    <circle cx="32" cy="32" r="12" stroke="#1C1C2E" stroke-width="2" />
                    <circle cx="32" cy="32" r="6" stroke="#1C1C2E" stroke-width="2" />
                    <circle cx="32" cy="32" r="2" fill="<?= $TEAL ?>" />
                    <line x1="38" y1="26" x2="50" y2="18" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" />
                    <polyline points="46,14 50,18 46,22" stroke="#1C1C2E" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em;">Goal Setting</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.6;">Set goals, stay motivated and achieve more.</p>
        </div>
    </div>
</section>

<!-- COURSES -->
<section style="background: #F8FAFA; padding: 80px 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 24px;">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 40px; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="display: inline-block; background: #E0F7F6; color: <?= $TEAL_DARK ?>; font-size: 13px; font-weight: 600; letter-spacing: 0.06em; padding: 5px 14px; border-radius: 20px; margin-bottom: 16px; text-transform: uppercase;">
                    All courses
                </div>
                <h2 style="font-size: clamp(28px, 3.5vw, 40px); font-weight: 700; letter-spacing: -0.02em; margin: 0;">
                    Financial Learning
                    <em style="font-family: 'Fraunces', serif; font-style: italic; font-weight: 400; color: <?= $TEAL ?>;">for everyone.</em>
                </h2>
            </div>
            <a href="#" style="display: flex; align-items: center; gap: 6px; color: <?= $TEAL ?>; font-weight: 600; font-size: 15px; text-decoration: none;">
                Browse all courses
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="<?= $TEAL ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;" class="courses-grid">
            <div style="background: white; border-radius: 16px; overflow: hidden; border: 1px solid #F0F0F0;">
                <div style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%); padding: 32px 24px; display: flex; align-items: center; justify-content: center; min-height: 110px; position: relative;">
                    <div style="position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.25); border-radius: 6px; padding: 3px 8px; font-size: 11px; font-weight: 700; color: white; letter-spacing: 0.05em;">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div style="padding: 20px;">
                    <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em;">Budgeting Basics</h3>
                    <p style="font-size: 13px; color: #6B7280; margin: 0 0 12px; line-height: 1.5;">Take control of your money with a simple, stress-free budget.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px;">
                        <span style="background: #F3F4F6; color: #374151; border-radius: 6px; padding: 3px 8px; font-size: 11px; font-weight: 500;">Tracking Expenses</span>
                        <span style="background: #F3F4F6; color: #374151; border-radius: 6px; padding: 3px 8px; font-size: 11px; font-weight: 500;">Needs vs Wants</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 4px; margin-bottom: 10px;">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="<?= $TEAL ?>">
                            <path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" />
                        </svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="<?= $TEAL ?>">
                            <path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" />
                        </svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="<?= $TEAL ?>">
                            <path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" />
                        </svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="<?= $TEAL ?>">
                            <path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" />
                        </svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="<?= $TEAL ?>">
                            <path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" />
                        </svg>
                        <span style="font-size: 13px; font-weight: 600; margin-left: 4px;">4.9</span>
                        <span style="font-size: 12px; color: #9CA3AF;">(102)</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 16px; font-size: 12px; color: #6B7280;">
                        <span>⏱ 1–2 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>
            <!-- Other courses... -->
        </div>
    </div>
</section>

<!-- WHO IT'S FOR -->
<section style="max-width: 1140px; margin: 0 auto; padding: 80px 24px;">
    <div style="margin-bottom: 56px;">
        <div style="display: inline-block; background: #E0F7F6; color: <?= $TEAL_DARK ?>; font-size: 13px; font-weight: 600; letter-spacing: 0.06em; padding: 5px 14px; border-radius: 20px; margin-bottom: 16px; text-transform: uppercase;">
            Who it's for
        </div>
        <h2 style="font-size: clamp(28px, 3.5vw, 40px); font-weight: 700; letter-spacing: -0.02em; margin: 0 0 10px;">Designed for every learner
            <em style="font-family: 'Fraunces', serif; font-style: italic; font-weight: 400; color: <?= $TEAL ?>;">and educator.</em>
        </h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="audience-grid">
        <div style="text-align: center; padding: 32px 20px;">
            <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                <svg width="72" height="72" viewBox="0 0 72 72" fill="none">
                    <circle cx="36" cy="26" r="10" stroke="#1C1C2E" stroke-width="2.5" />
                    <path d="M16 58c0-11 9-18 20-18s20 7 20 18" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M26 16c0 0 2-6 10-6s10 6 10 6" stroke="<?= $TEAL ?>" stroke-width="2.5" stroke-linecap="round" />
                    <rect x="30" y="10" width="12" height="4" rx="2" fill="<?= $TEAL ?>" opacity="0.3" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 10px;">Students</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.65;">Engaging courses for primary and secondary school learners.</p>
        </div>
        <div style="text-align: center; padding: 32px 20px;">
            <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                <svg width="72" height="72" viewBox="0 0 72 72" fill="none">
                    <circle cx="26" cy="24" r="8" stroke="#1C1C2E" stroke-width="2.5" />
                    <circle cx="46" cy="24" r="8" stroke="#1C1C2E" stroke-width="2.5" />
                    <path d="M10 58c0-9 7-15 16-15s16 6 16 15" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M30 58c0-9 7-15 16-15s16 6 16 15" stroke="#1C1C2E" stroke-width="2.5" stroke-linecap="round" />
                    <circle cx="36" cy="44" r="4" fill="<?= $TEAL ?>" opacity="0.4" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 10px;">Parents</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.65;">Learn together as a family and build healthy money habits.</p>
        </div>
        <div style="text-align: center; padding: 32px 20px;">
            <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                <svg width="72" height="72" viewBox="0 0 72 72" fill="none">
                    <rect x="18" y="16" width="36" height="26" rx="3" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="18" y1="24" x2="54" y2="24" stroke="<?= $TEAL ?>" stroke-width="2.5" />
                    <line x1="26" y1="30" x2="46" y2="30" stroke="#1C1C2E" stroke-width="2" />
                    <line x1="26" y1="36" x2="40" y2="36" stroke="#1C1C2E" stroke-width="2" />
                    <circle cx="36" cy="52" r="5" stroke="#1C1C2E" stroke-width="2.5" />
                    <line x1="30" y1="42" x2="28" y2="57" stroke="#1C1C2E" stroke-width="2" stroke-linecap="round" />
                    <line x1="42" y1="42" x2="44" y2="57" stroke="#1C1C2E" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 10px;">Teachers</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.65;">Ready-to-teach lessons and classroom resources.</p>
        </div>
        <div style="text-align: center; padding: 32px 20px;">
            <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                <svg width="72" height="72" viewBox="0 0 72 72" fill="none">
                    <rect x="14" y="30" width="44" height="32" rx="2" stroke="#1C1C2E" stroke-width="2.5" />
                    <path d="M8 32L36 12l28 20" stroke="#1C1C2E" stroke-width="2.5" stroke-linejoin="round" />
                    <rect x="28" y="44" width="16" height="18" rx="2" stroke="#1C1C2E" stroke-width="2.5" />
                    <rect x="20" y="36" width="8" height="8" rx="1" fill="<?= $TEAL ?>" opacity="0.4" />
                    <rect x="44" y="36" width="8" height="8" rx="1" fill="<?= $TEAL ?>" opacity="0.4" />
                    <line x1="36" y1="12" x2="36" y2="6" stroke="#1C1C2E" stroke-width="2.5" />
                    <rect x="33" y="4" width="6" height="4" rx="1" fill="<?= $TEAL ?>" />
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 10px;">Schools</h3>
            <p style="font-size: 14px; color: #6B7280; margin: 0; line-height: 1.65;">Curriculum-aligned programs for whole schools and communities.</p>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section style="padding: 0 24px 80px;">
    <div style="max-width: 1140px; margin: 0 auto; background: linear-gradient(135deg, <?= $TEAL ?> 0%, #00A0A0 60%, #0080C0 100%); border-radius: 20px; padding: 56px 64px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 32px; position: relative; overflow: hidden;">
        <div style="position: absolute; right: -40px; top: -40px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,0.07);"></div>
        <div style="position: absolute; right: 100px; bottom: -60px; width: 180px; height: 180px; border-radius: 50%; background: rgba(255,255,255,0.05);"></div>
        <div style="position: relative;">
            <h2 style="font-size: clamp(22px, 3vw, 32px); font-weight: 700; color: white; margin: 0 0 10px; letter-spacing: -0.02em;">
                Not sure where to start?
            </h2>
            <p style="color: rgba(255,255,255,0.85); font-size: 16px; margin: 0; max-width: 440px;">
                Take our free 2-minute quiz and we'll recommend the best course for your situation.
            </p>
        </div>
        <div style="display: flex; gap: 12px; flex-shrink: 0; position: relative;">
            <button style="background: white; border: none; border-radius: 10px; padding: 14px 24px; font-size: 15px; font-weight: 600; color: <?= $TEAL_DARK ?>; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                Take the quiz →
            </button>
            <button style="background: rgba(255,255,255,0.15); border: 2px solid rgba(255,255,255,0.5); border-radius: 10px; padding: 14px 24px; font-size: 15px; font-weight: 600; color: white; cursor: pointer;">
                Browse all
            </button>
        </div>
    </div>
</section>
