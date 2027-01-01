<?php
/**
 * @package Create_Block_Theme
 */
class Test_Create_Block_Theme_Utils extends WP_UnitTestCase {

	public function test_replace_namespace_in_pattern() {
		$pattern_string = '<?php
/**
 * Title: index
 * Slug: old-slug/index
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header-minimal","tagName":"header"} /-->
';

		$updated_pattern_string = CBT_Theme_Utils::replace_namespace( $pattern_string, 'old-slug', 'new-slug', 'Old Name', 'New Name' );
		$this->assertStringContainsString( 'Slug: new-slug/index', $updated_pattern_string );
		$this->assertStringNotContainsString( 'old-slug', $updated_pattern_string );
	}

	public function test_replace_namespace_in_code() {
		$code_string = "<?php
/**
 * old-slug functions and definitions
 *
 * @package old-slug
 * @since old-slug 1.0
 */

if ( ! function_exists( 'old_slug_support' ) ) :

	function old_slug_support() {
";

		$updated_code_string = CBT_Theme_Utils::replace_namespace( $code_string, 'old-slug', 'new-slug', 'Old Name', 'New Name' );
		$this->assertStringContainsString( '@package new-slug', $updated_code_string );
		$this->assertStringNotContainsString( 'old-slug', $updated_code_string );
		$this->assertStringContainsString( 'function new_slug_support', $updated_code_string );
		$this->assertStringContainsString( "function_exists( 'new_slug_support' )", $updated_code_string );
	}

	public function test_replace_namespace_in_code_with_single_word_slug() {
		$code_string = "<?php
/**
 * oldslug functions and definitions
 *
 * @package oldslug
 * @since oldslug 1.0
 */

if ( ! function_exists( 'oldslug_support' ) ) :

	function oldslug_support() {
";

		$updated_code_string = CBT_Theme_Utils::replace_namespace( $code_string, 'oldslug', sanitize_title( 'New Slug' ), 'OldSlug', 'New Slug' );
		$this->assertStringContainsString( '@package new-slug', $updated_code_string );
		$this->assertStringNotContainsString( 'old-slug', $updated_code_string );
		$this->assertStringContainsString( 'function new_slug_support', $updated_code_string );
		$this->assertStringContainsString( "function_exists( 'new_slug_support' )", $updated_code_string );
	}

	public function test_clone_theme_to_folder_only_skips_root_template_folders() {
		// A source folder ending in "parts" used to cause every file to be skipped.
		$base        = get_temp_dir() . uniqid( 'cbt-clone-' );
		$source      = $base . '/spare-parts';
		$destination = $base . '/clone';

		$copied  = array( 'style.css', 'functions.php', 'assets/spare-parts/extra.css', 'assets/templates/extra.css' );
		$skipped = array( 'templates/index.html', 'parts/header.html', 'block-templates/index.html', 'block-template-parts/header.html' );

		foreach ( array_merge( $copied, $skipped ) as $file ) {
			wp_mkdir_p( dirname( "$source/$file" ) );
			file_put_contents( "$source/$file", 'content' );
		}
		wp_mkdir_p( $destination );

		$filter = function () use ( $source ) {
			return $source;
		};
		add_filter( 'stylesheet_directory', $filter );
		// Directories are also read as files, which raises warnings unrelated to this test.
		@CBT_Theme_Utils::clone_theme_to_folder( $destination, 'new-slug', 'New Name' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		remove_filter( 'stylesheet_directory', $filter );

		foreach ( $copied as $file ) {
			$this->assertFileExists( "$destination/$file" );
		}
		foreach ( $skipped as $file ) {
			$this->assertFileDoesNotExist( "$destination/$file" );
		}
	}
}
