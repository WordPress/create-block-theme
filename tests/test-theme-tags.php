<?php
/**
 * @package Create_Block_Theme
 */
class Test_Create_Block_Theme_Tags extends WP_UnitTestCase {

	public function test_theme_tags_list_normalizes_case_and_spacing() {
		$theme = array(
			'tags-subject'  => array( 'Blog' ),
			'tags-features' => array( 'Block-Styles', 'RTL-Language-Support' ),
			'tags_custom'   => 'Translation Ready, blog, , custom-tag',
		);

		$this->assertSame(
			'blog, block-styles, rtl-language-support, translation-ready, custom-tag',
			CBT_Theme_Tags::theme_tags_list( $theme )
		);
	}

	public function test_theme_tags_list_empty() {
		$this->assertSame( '', CBT_Theme_Tags::theme_tags_list( array() ) );
	}
}
