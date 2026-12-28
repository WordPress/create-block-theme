/**
 * WordPress dependencies
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

test.describe( 'Create Block Theme — Site Editor Sidebar', () => {
	test( 'plugin sidebar button is present in the editor toolbar', async ( {
		admin,
		page,
	} ) => {
		await admin.visitSiteEditor( { canvas: 'edit' } );
		await expect(
			page.getByRole( 'button', { name: 'Create Block Theme' } )
		).toBeVisible();
	} );

	test( 'clicking the toolbar button opens the plugin sidebar', async ( {
		admin,
		page,
	} ) => {
		await admin.visitSiteEditor( { canvas: 'edit' } );
		await page
			.getByRole( 'button', { name: 'Create Block Theme' } )
			.click();
		await expect(
			page.getByRole( 'button', { name: 'Save Changes to Theme' } )
		).toBeVisible();
	} );
} );

test.describe( 'Create Block Theme — Save Patterns', () => {
	test.beforeEach( async ( { admin, page, requestUtils } ) => {
		await page.route(
			/create-block-theme(\/|%2F)v1(\/|%2F)save/,
			( route ) => route.fulfill( { json: { status: 'SUCCESS' } } )
		);
		page.on( 'dialog', ( dialog ) => dialog.accept() );

		const { id } = await requestUtils.createBlock( {
			title: 'Test Pattern',
			content: '',
			status: 'publish',
		} );
		await admin.visitSiteEditor( {
			postType: 'wp_block',
			postId: id,
			canvas: 'edit',
		} );
		await page
			.getByRole( 'button', { name: 'Create Block Theme' } )
			.click();
		await page
			.getByRole( 'button', { name: 'Save Changes to Theme' } )
			.click();
		await page.getByLabel( 'Save Patterns' ).check();
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllBlocks();
	} );

	test( 'redirects to the Patterns page after saving the edited pattern', async ( {
		page,
	} ) => {
		await page
			.getByRole( 'button', { name: 'Save Changes', exact: true } )
			.click();
		await expect(
			page.getByRole( 'heading', { name: 'Patterns', level: 1 } )
		).toBeVisible();
	} );

	test( 'shows an error when the pattern has unsaved changes', async ( {
		editor,
		page,
	} ) => {
		await editor.insertBlock( { name: 'core/paragraph' } );
		await page
			.getByRole( 'button', { name: 'Save Changes', exact: true } )
			.click();
		await expect(
			page
				.getByTestId( 'snackbar' )
				.filter( { hasText: 'You have unsaved pattern changes.' } )
		).toBeVisible();
	} );
} );
