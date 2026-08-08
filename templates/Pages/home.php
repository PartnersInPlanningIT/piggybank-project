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
</main>