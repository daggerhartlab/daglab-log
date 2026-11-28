<?php

namespace DagLabLog\Tests;

use Brain\Monkey;

/**
 * Base test case: sets up and tears down Brain Monkey around every test, and
 * clears the environment variables WordPress reads for the environment type,
 * so the host's environment can't leak in.
 */
abstract class TestCase extends \PHPUnit\Framework\TestCase {

	/**
	 * Environment variables cleared before each test.
	 */
	const ENV_KEYS = [ 'WP_ENVIRONMENT_TYPE' ];

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();

		foreach ( static::ENV_KEYS as $key ) {
			putenv( $key );
			unset( $_ENV[ $key ] );
		}
	}

	protected function tearDown(): void {
		// Count Brain Monkey expectations (e.g. expect( 'wp_mail' )->never()) as assertions.
		$this->addToAssertionCount( \Mockery::getContainer()->mockery_getExpectationCount() );
		Monkey\tearDown();
		parent::tearDown();
	}

}
