<?php

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.10.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */
$this->assign('title', 'The Piggy Bank Project');
$this->set('activeNav', 'home');

?>

<main class="main-content">
    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <h1 class="display-4">Learn money <i>skills for life.</i></h1>
                <p class="hero-copy">
                    Fun, practical online courses that help kids, teens and families build confidence with money.
                </p>
                <div class="hero-actions">
                    <?= $this->Html->link('Explore courses', '/courses', ['class' => 'btn btn-info btn-lg mr-5']) ?>
                    <?= $this->Html->link('Start learning', '/', ['class' => 'btn btn-secondary btn-lg']) ?>
                    <!-- ^ could link to "my profile"? -->
                </div>
                <div class="card-group mt-3">
                    <div class="card mb-3 border-0">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <!-- TODO: Change these icons to be a book, trophy, and certificate; may end up just removing this part. -->
                                <?= $this->Html->image('icons/children.png', [
                                    'alt' => 'Flaticon icon of a child.',
                                    'class' => 'img-fluid rounded-start mt-5',
                                ]) ?>
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Interactive lessons</h5>
                                    <p class="card-text">Engaging and age-appropriate content</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3 border-0">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <?= $this->Html->image('icons/children.png', [
                                    'alt' => 'Flaticon icon of a child.',
                                    'class' => 'img-fluid rounded-start mt-5',
                                ]) ?>
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Real-world skills</h5>
                                    <p class="card-text">Practical tools for everyday life</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3 border-0">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <?= $this->Html->image('icons/children.png', [
                                    'alt' => 'Flaticon icon of a child.',
                                    'class' => 'img-fluid rounded-start mt-5',
                                ]) ?>
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Certificates</h5>
                                    <p class="card-text">Earn achievements as you learn</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-image-card">
                    <?= $this->Html->image('child-with-piggy-bank.jpg', [
                        'alt' => 'Young boy smiling while saving money in a crowned piggy bank, demonstrating financial responsibility.',
                        'class' => 'img-fluid rounded-lg shadow-sm',
                        // Image sourced from https://www.pexels.com/photo/boy-in-gray-long-sleeve-shirt-putting-coins-in-a-piggy-bank-12955547/
                    ]) ?>
                </div>
            </div>
        </div>
    </div>



    <div class="container my-5">
        <h2>What you'll learn</h2>
        <h3 class="mb-3">Four essential modules. Real life skills.</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">
            <div class="card border-0">
                <h2 class="text-center"><span class="badge text-bg-info rounded-pill">1</span></h2>
                <?= $this->Html->image('icons/wallet.png', [
                    'alt' => 'Flaticon icon of a wallet.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Budgeting</h5>
                    <p class="card-text">Understand needs vs. wants and plan with confidence.</p>
                </div>
            </div>
            <div class="card border-0">
                <h2 class="text-center"><span class="badge text-bg-info rounded-pill">2</span></h2>
                <?= $this->Html->image('icons/save-money.png', [
                    'alt' => 'Flaticon icon of a piggy bank.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Saving</h5>
                    <p class="card-text">Build saving habits and watch your money grow.</p>
                </div>
            </div>
            <div class="card border-0">
                <h2 class="text-center"><span class="badge text-bg-info rounded-pill">3</span></h2>
                <?= $this->Html->image('icons/shopping-cart.png', [
                    'alt' => 'Flaticon icon of a shopping cart.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Smart Spending</h5>
                    <p class="card-text">Make thoughtful choices and get the best value.</p>
                </div>
            </div>
            <div class="card border-0">
                <h2 class="text-center"><span class="badge text-bg-info rounded-pill">4</span></h2>
                <?= $this->Html->image('icons/target.png', [
                    'alt' => 'Flaticon icon of a target with an arrow in it.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Goal Setting</h5>
                    <p class="card-text">Set goals, stay motivated and achieve more.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="container my-5">
        <h2>Who it's for</h2>
        <h3 class="mb-3">Designed for every learner and educator.</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">
            <div class="card border-0">
                <?= $this->Html->image('icons/children.png', [
                    'alt' => 'Flaticon icon of a child.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Students</h5>
                    <p class="card-text">Engaging courses for primary and secondary school learners.</p>
                </div>
            </div>
            <div class="card border-0">
                <?= $this->Html->image('icons/couple.png', [
                    'alt' => 'Flaticon icon of a couple.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Parents</h5>
                    <p class="card-text">Learn together as a family and build healthy money habits.</p>
                </div>
            </div>
            <div class="card border-0">
                <?= $this->Html->image('icons/tutor.png', [
                    'alt' => 'Flaticon icon of a teacher.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Teachers</h5>
                    <p class="card-text">Ready-to-teach lessons and classroom resources.</p>
                </div>
            </div>
            <div class="card border-0">
                <?= $this->Html->image('icons/school.png', [
                    'alt' => 'Flaticon icon of a school.',
                    'class' => 'card-img-top mt-3 px-5',
                ]) ?>
                <div class="card-body">
                    <h5 class="card-title">Schools</h5>
                    <p class="card-text">Curriculum-aligned programs for whole schools and communities.</p>
                </div>
            </div>
        </div>

    </div>
    <!--
    <div class="jumbotron jumbotron-fluid my-5">
        <div class="container">
            TODO: Continue here once courses have been created
            <h2>Featured courses</h2>
            <h2>Why learn with us?</h2>
        </div>
    </div> -->

</main>