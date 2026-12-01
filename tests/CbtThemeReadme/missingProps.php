<?php

require_once __DIR__ . '/base.php';

/**
 * Test that CBT_Theme_Readme::update() adds the header properties that the
 * readme does not have yet, and does not duplicate the ones it has.
 *
 * @package Create_Block_Theme
 * @covers CBT_Theme_Readme::update
 * @group readme
 */
class CBT_ThemeReadme_MissingProps extends CBT_Theme_Readme_UnitTestCase {

	/**
	 * Theme data to save, with no credits to add.
	 *
	 * @return array
	 */
	private function get_theme_data() {
		return array(
			'description'         => 'Test description.',
			'author'              => 'New author',
			'wp_version'          => '6.8',
			'requires_wp'         => '6.5',
			'image_credits'       => '',
			'recommended_plugins' => '',
			'font_credits'        => '',
		);
	}

	/**
	 * Properties that are missing are added at the end of the header, in order,
	 * before the first section. The property that is there is updated.
	 */
	public function test_update_adds_the_missing_header_properties() {
		$readme_content = "=== Test Theme ===\nContributors: Old author\nStable tag: 1.0\n\n== Description ==\nOld description.\n";

		$readme = CBT_Theme_Readme::update( $this->get_theme_data(), $readme_content );

		$this->assertStringContainsString(
			"=== Test Theme ===\nContributors: New author\nStable tag: 1.0\nRequires at least: 6.5\nTested up to: 6.8\n\n== Description ==",
			$readme,
			'The missing properties are not at the end of the header.'
		);
	}

	/**
	 * A readme with a title and sections only gets its properties after the title.
	 */
	public function test_update_adds_the_header_properties_to_a_readme_without_any() {
		$readme_content = "=== Test Theme ===\n\n== Description ==\nOld description.\n";

		$readme = CBT_Theme_Readme::update( $this->get_theme_data(), $readme_content );

		$this->assertStringContainsString(
			"=== Test Theme ===\nContributors: New author\nRequires at least: 6.5\nTested up to: 6.8\n\n== Description ==",
			$readme,
			'The properties are not between the title and the first section.'
		);
	}

	/**
	 * Properties that are there are updated in place and are not duplicated.
	 */
	public function test_update_does_not_duplicate_the_header_properties() {
		$readme_content = "=== Test Theme ===\nContributors: Old author\nRequires at least: 6.0\nTested up to: 6.1\n\n== Description ==\nOld description.\n";

		$readme = CBT_Theme_Readme::update( $this->get_theme_data(), $readme_content );

		$this->assertSame( 1, substr_count( $readme, 'Contributors:' ), 'Contributors is duplicated.' );
		$this->assertSame( 1, substr_count( $readme, 'Requires at least:' ), 'Requires at least is duplicated.' );
		$this->assertSame( 1, substr_count( $readme, 'Tested up to:' ), 'Tested up to is duplicated.' );
		$this->assertStringContainsString( "Contributors: New author\nRequires at least: 6.5\nTested up to: 6.8\n", $readme, 'The properties are not updated in place.' );
	}
}
