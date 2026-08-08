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
    <div class="jumbotron jumbotron-fluid my-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h1 class="display-4">Learn money <i>skills for life.</i></h1>
                    <p class="hero-copy">
                        Fun, practical online courses that help kids, teens and families build confidence with money.
                    </p>
                    <div class="hero-actions">
                        <?= $this->Html->link('Explore courses', '/courses', ['class' => 'btn btn-info btn-lg mr-5']) ?>
                        <?= $this->Html->link('Start learning', '/', ['class' => 'btn btn-secondary btn-lg']) ?>
                        <!-- ^ could link to "my profile"? -->
                    </div>
                </div>
                <div class="col-lg-6">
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
    </div>


    <div class="jumbotron jumbotron-fluid my-5">
        <div class="container">
            <h2>What You'll Learn</h2>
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
            <a href="https://www.flaticon.com/free-animated-icons/business-and-finance" title="business and finance animated icons">Business and finance animated icons created by Magnific - Flaticon</a>
        </div>

    </div>

</main>