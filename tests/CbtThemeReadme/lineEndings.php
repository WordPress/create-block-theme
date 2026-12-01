<?php

require_once __DIR__ . '/base.php';

/**
 * Test that CBT_Theme_Readme keeps the lines of a readme.txt apart and uses
 * only Unix line endings, whatever line endings the readme started with.
 *
 * @package Create_Block_Theme
 * @covers CBT_Theme_Readme::update
 * @group readme
 */
class CBT_ThemeReadme_LineEndings extends CBT_Theme_Readme_UnitTestCase {

	/**
	 * Theme data to save, with no credits to add.
	 *
	 * @param array $overrides Values to replace.
	 * @return array
	 */
	private function get_theme_data( $overrides = array() ) {
		return array_merge(
			array(
				'description'         => 'Test description.',
				'author'              => 'New author',
				'wp_version'          => '6.8',
				'requires_wp'         => '6.5',
				'image_credits'       => '',
				'recommended_plugins' => '',
				'font_credits'        => '',
			),
			$overrides
		);
	}

	/**
	 * A readme.txt saved with Windows (CRLF) line endings must keep its lines.
	 */
	public function test_update_keeps_the_lines_of_a_crlf_readme() {
		$readme_content = "=== Test Theme ===\r\nContributors: Old author\r\nRequires at least: 6.5\r\nTested up to: 6.8\r\n\r\n== Description ==\r\nOld description.\r\n\r\n== Copyright ==\r\nGPL.\r\n";

		$readme = CBT_Theme_Readme::update( $this->get_theme_data(), $readme_content );

		$this->assertStringNotContainsString( "\r", $readme, 'The readme content contains DOS newlines.' );
		$this->assertStringContainsString( "=== Test Theme ===\nContributors: New author\nRequires at least: 6.5\nTested up to: 6.8\n", $readme, 'The header lines are not on separate lines.' );
		$this->assertStringContainsString( "== Copyright ==\nGPL.", $readme, 'The Copyright section title is not on its own line.' );
	}

	/**
	 * A readme.txt with mixed line endings must end up with Unix line endings only.
	 */
	public function test_update_converts_mixed_line_endings_to_unix() {
		$readme_content = "=== Test Theme ===\r\nContributors: Old author\nRequires at least: 6.5\r\nTested up to: 6.8\n\n== Description ==\r\nOld description.\n";

		$readme = CBT_Theme_Readme::update( $this->get_theme_data(), $readme_content );

		$this->assertStringNotContainsString( "\r", $readme, 'The readme content contains DOS newlines.' );
		$this->assertStringContainsString( "=== Test Theme ===\nContributors: New author\nRequires at least: 6.5\nTested up to: 6.8\n", $readme, 'The header lines are not on separate lines.' );
	}

	/**
	 * Credits text that contains CRLF line breaks must keep one line per entry.
	 */
	public function test_update_keeps_the_lines_of_credits_with_crlf() {
		$readme_content = "=== Test Theme ===\nContributors: Old author\nRequires at least: 6.5\nTested up to: 6.8\n\n== Description ==\nOld description.\n";

		$readme = CBT_Theme_Readme::update(
			$this->get_theme_data(
				array(
					'font_credits'  => "Font One - license A\r\nFont Two - license B\r\nFont Three - license C",
					'image_credits' => "Image One\r\nImage Two",
				)
			),
			$readme_content
		);

		$this->assertStringNotContainsString( "\r", $readme, 'The readme content contains DOS newlines.' );
		$this->assertStringContainsString( "Font One - license A\nFont Two - license B\nFont Three - license C", $readme, 'The font credits lines are joined.' );
		$this->assertStringContainsString( "Image One\nImage Two", $readme, 'The image credits lines are joined.' );
	}
}
