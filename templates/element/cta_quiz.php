<section class="container cta-section">
    <div class="cta-banner">
        <div class="cta-content">
            <h2 class="cta-title">
                Not sure where to start?
            </h2>

            <p class="cta-text">
                Take our free 2-minute quiz and we'll recommend the best
                course for your situation.
            </p>
        </div>

        <div class="cta-actions">
            <?= $this->Html->link(
                'Take the quiz →',
                [
                    'controller' => 'RecommendationQuiz',
                    'action' => 'index',
                    'plugin' => null,
                ],
                [
                    'class' => 'btn btn-white',
                ]
            ) ?>

            <?= $this->Html->link(
                'Browse all',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                    'plugin' => null,
                ],
                [
                    'class' => 'btn btn-outline-white',
                ]
            ) ?>
        </div>
    </div>
</section>
