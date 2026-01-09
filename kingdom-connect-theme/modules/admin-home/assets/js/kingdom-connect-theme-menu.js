document.addEventListener( 'DOMContentLoaded', () => {
	const links = document.querySelectorAll( 'a[href="admin.php?page=kingdom-connect-theme-ai-site-planner"], a[href="admin.php?page=kingdom-connect-theme-theme-builder"]' );
	links.forEach( ( link ) => {
		link.setAttribute( 'target', '_blank' );
	} );
} );

