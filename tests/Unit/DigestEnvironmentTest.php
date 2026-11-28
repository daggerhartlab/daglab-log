<?php

namespace DagLabLog\Tests\Unit;

use Brain\Monkey\Functions;
use DagLabLog\Cron\EmailDigest;
use DagLabLog\Settings;
use DagLabLog\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * Digest emails are only sent where the environment allows it.
 */
class DigestEnvironmentTest extends TestCase {

	private function withEnvironment( string $type ): void {
		Functions\when( 'wp_get_environment_type' )->justReturn( $type );
	}

	private function withDigestEnabled( bool $enabled ): void {
		Functions\when( 'get_option' )->justReturn( [ 'digest_enabled' => $enabled ] );
	}

	public static function environments(): array {
		return [
			'production' => [ 'production', true ],
			'staging' => [ 'staging', false ],
			'development' => [ 'development', false ],
			'local' => [ 'local', false ],
		];
	}

	#[DataProvider( 'environments' )]
	public function testAllowedOnlyInProduction( string $type, bool $allowed ): void {
		$this->withEnvironment( $type );

		$this->assertSame( $allowed, Settings::digestAllowedHere() );
	}

	#[RunInSeparateProcess]
	public function testConstantFalseBlocksProduction(): void {
		$this->withEnvironment( 'production' );
		define( 'DAGLAB_LOG_DIGEST_ENABLED', false );

		$this->assertFalse( Settings::digestAllowedHere() );
	}

	#[RunInSeparateProcess]
	public function testConstantTrueAllowsStaging(): void {
		$this->withEnvironment( 'staging' );
		define( 'DAGLAB_LOG_DIGEST_ENABLED', true );

		$this->assertTrue( Settings::digestAllowedHere() );
	}

	public function testProcessSendsNothingOutsideProduction(): void {
		$this->withEnvironment( 'staging' );
		$this->withDigestEnabled( true );
		Functions\expect( 'wp_mail' )->never();

		( new EmailDigest() )->process();
	}

	public function testProcessSendsNothingWhenDigestDisabled(): void {
		$this->withEnvironment( 'production' );
		$this->withDigestEnabled( false );
		Functions\expect( 'wp_mail' )->never();

		( new EmailDigest() )->process();
	}

	public function testScheduleJobSkippedOutsideProduction(): void {
		$this->withEnvironment( 'staging' );
		Functions\when( 'wp_next_scheduled' )->justReturn( false );
		Functions\expect( 'wp_schedule_event' )->never();

		( new EmailDigest() )->scheduleJob( true, 'daily' );
	}

	public function testScheduleJobRunsInProduction(): void {
		$this->withEnvironment( 'production' );
		Functions\when( 'wp_next_scheduled' )->justReturn( false );
		Functions\expect( 'wp_schedule_event' )->once();

		( new EmailDigest() )->scheduleJob( true, 'daily' );
	}

}
