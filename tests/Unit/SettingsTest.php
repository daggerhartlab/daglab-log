<?php

namespace DagLabLog\Tests\Unit;

use Brain\Monkey\Functions;
use DagLabLog\Settings;
use DagLabLog\Tests\TestCase;

class SettingsTest extends TestCase {

	public function testAllReturnsDefaultsWhenNothingStored(): void {
		Functions\when( 'get_option' )->justReturn( false );

		$this->assertSame( Settings::DEFAULT_VALUES, Settings::all() );
	}

	public function testAllOverlaysStoredValuesOnDefaults(): void {
		Functions\when( 'get_option' )->justReturn( [ 'digest_enabled' => true, 'digest_email' => 'a@example.com' ] );

		$all = Settings::all();

		$this->assertTrue( $all['digest_enabled'] );
		$this->assertSame( 'a@example.com', $all['digest_email'] );
		$this->assertSame( 'daily', $all['digest_frequency'] );
	}

}
