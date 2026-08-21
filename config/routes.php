<?php

/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */

return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'home']);
        $builder->connect('/about-us', ['controller' => 'Pages', 'action' => 'display', 'about-us']);
        $builder->connect('/privacy-policy', ['controller' => 'Pages', 'action' => 'display', 'privacy-policy']);
        $builder->connect('/terms-and-conditions', ['controller' => 'Pages', 'action' => 'display', 'terms-and-conditions']);
        $builder->connect(
            '/recommendation-quiz',
            [
                'controller' => 'Pages',
                'action' => 'recommendationQuiz',
            ]
        );
        $builder->connect('/courses', ['controller' => 'Courses', 'action' => 'index']);
        $builder->connect(
            '/courses/{courseSlug}/enrol',
            [
                'controller' => 'Courses',
                'action' => 'enrol',
            ],
            [
                'pass' => ['courseSlug'],
            ]
        );

        $builder->connect(
            '/courses/{courseSlug}/quiz',
            [
                'controller' => 'Courses',
                'action' => 'quiz',
            ],
            [
                'pass' => ['courseSlug'],
            ]
        );

        $builder->connect(
            '/courses/{courseSlug}/quiz/submit',
            [
                'controller' => 'Courses',
                'action' => 'submitQuiz',
            ],
            [
                'pass' => ['courseSlug'],
            ]
        );

        $builder->connect(
            '/courses/{courseSlug}/quiz/retry',
            [
                'controller' => 'Courses',
                'action' => 'retryQuiz',
            ],
            [
                'pass' => ['courseSlug'],
            ]
        );

        $builder->connect(
            '/courses/{courseSlug}/{lessonSlug}/complete',
            [
                'controller' => 'Courses',
                'action' => 'completeLesson',
            ],
            [
                'pass' => ['courseSlug', 'lessonSlug'],
            ]
        );
        $builder->connect(
            '/courses/{courseSlug}',
            [
                'controller' => 'Courses',
                'action' => 'content',
            ],
            [
                'pass' => ['courseSlug'],
            ]
        );

        $builder->connect(
            '/courses/{courseSlug}/{lessonSlug}',
            [
                'controller' => 'Courses',
                'action' => 'content',
            ],
            [
                'pass' => ['courseSlug', 'lessonSlug'],
            ]
        );
        $builder->connect('/contact', ['controller' => 'Enquiries', 'action' => 'contact']);
        $builder->connect('/contact/success', ['controller' => 'Enquiries', 'action' => 'success']);

        $builder->connect('/admin', [
            'prefix' => 'Admin',
            'controller' => 'Insights',
            'action' => 'index',
        ]);
        $builder->connect('/admin/insights', [
            'prefix' => 'Admin',
            'controller' => 'Insights',
            'action' => 'index',
        ]);
        $builder->connect('/admin/learners', [
            'prefix' => 'Admin',
            'controller' => 'Learners',
            'action' => 'index',
        ]);
        $builder->connect('/admin/manage-courses', [
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'index',
        ]);
        $builder->connect('/admin/manage-courses/add', [
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'add',
        ]);
        $builder->connect('/admin/manage-courses/{id}/edit', [
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'edit',
        ], [
            'pass' => ['id'],
            'id' => '\d+',
        ]);
        $builder->connect('/admin/manage-courses/{id}', [
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'view',
        ], [
            'pass' => ['id'],
            'id' => '\d+',
        ]);
        $builder->connect('/admin/manage-content', [
            'plugin' => 'ContentBlocks',
            'controller' => 'ContentBlocks',
            'action' => 'index',
        ]);
        $builder->connect('/admin/manage-content/edit/{id}', [
            'plugin' => 'ContentBlocks',
            'controller' => 'ContentBlocks',
            'action' => 'edit',
        ], [
            'pass' => ['id'],
            'id' => '\\d+',
        ]);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * It is NOT recommended to use fallback routes after your initial prototyping phase!
         * See https://book.cakephp.org/5/en/development/routing.html#fallbacks-method for more information
         */
        $builder->fallbacks(DashedRoute::class);
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
