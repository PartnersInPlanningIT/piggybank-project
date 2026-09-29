<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Core\Configure;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Error page integration tests.
 */
class ErrorPageTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * A missing controller should use the branded 404 page in debug mode too.
     *
     * @return void
     */
    public function testMissingControllerRendersBrandedNotFoundPageInDebugMode(): void
    {
        $debug = Configure::read('debug');
        Configure::write('debug', true);

        try {
            $this->get('/co');

            $this->assertResponseCode(404);
            $this->assertResponseContains('404 · Page not found');
            $this->assertResponseContains('This page seems to be');
            $this->assertResponseContains('Return home');
            $this->assertResponseContains('site-nav');
            $this->assertResponseContains('error-page.css');
            $this->assertResponseNotContains('Missing Controller');
            $this->assertResponseNotContains('CoController could not be found');
            $this->assertResponseNotContains('stack-frames');
        } finally {
            Configure::write('debug', $debug);
        }
    }

    /**
     * A missing route should render the branded production 404 page.
     *
     * @return void
     */
    public function testMissingRouteRendersBrandedNotFoundPage(): void
    {
        $debug = Configure::read('debug');
        Configure::write('debug', false);

        try {
            $this->get('/this-page-does-not-exist-anywhere');

            $this->assertResponseCode(404);
            $this->assertResponseContains('404 · Page not found');
            $this->assertResponseContains('This page seems to be');
            $this->assertResponseContains('missing.');
            $this->assertResponseContains('Return home');
            $this->assertResponseContains('Browse courses');
            $this->assertResponseContains('Contact our team');
            $this->assertResponseContains('site-nav');
            $this->assertResponseContains('site-footer');
            $this->assertResponseContains('error-page.css');
            $this->assertResponseNotContains('stack-frames');
        } finally {
            Configure::write('debug', $debug);
        }
    }

    /**
     * Other client errors should retain their own status and generic copy.
     *
     * @return void
     */
    public function testForbiddenRequestIsNotPresentedAsNotFound(): void
    {
        $debug = Configure::read('debug');
        Configure::write('debug', false);

        try {
            $this->post('/pages/home', ['unexpected' => 'value']);

            $this->assertResponseCode(403);
            $this->assertResponseContains('403 · Request error');
            $this->assertResponseContains('unexpected');
            $this->assertResponseContains('roadblock.');
            $this->assertResponseNotContains('404 · Page not found');
        } finally {
            Configure::write('debug', $debug);
        }
    }
}
