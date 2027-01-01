<?php
/**
 * Test readme line ending normalization.
 *
 * @package Create_Block_Theme
 * @covers CBT_Theme_Readme::sanitize
 * @group readme
 */
class CBT_ThemeReadme_Sanitize extends WP_UnitTestCase {

	/**
	 * @dataProvider data_line_endings
	 */
	public function test_normalizes_line_endings( $input, $expected ) {
		$sanitize = new ReflectionMethod( CBT_Theme_Readme::class, 'sanitize' );
		if ( PHP_VERSION_ID < 80100 ) {
			$sanitize->setAccessible( true );
		}

		$result = $sanitize->invoke( null, $input );
		$this->assertSame( $expected, $result );
		$this->assertSame( $result, $sanitize->invoke( null, $result ) );
	}

	/**
	 * Readme samples and their expected LF equivalents.
	 */
	public static function data_line_endings() {
		return array(
			'CR only'                     => array( "Header\r\rBody\r", "Header\n\nBody\n" ),
			'CRLF only'                   => array( "Header\r\n\r\nBody\r\n", "Header\n\nBody\n" ),
			'mixed without final newline' => array( "Café\r\n\rRésumé\nFin", "Café\n\nRésumé\nFin" ),
		);
	}
}
