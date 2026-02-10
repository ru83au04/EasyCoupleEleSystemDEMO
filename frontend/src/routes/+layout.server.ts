import type { LayoutServerLoad } from './$types';
import { redirect } from '@sveltejs/kit';

export const load: LayoutServerLoad = ({ locals, url, fetch }) => {
	const PUBLIC_ROUTES = ['/', '/member'];
	const isPublicRoute = PUBLIC_ROUTES.includes(url.pathname);
	const user = locals.user;

	if (user && url.pathname === '/') {
		throw redirect(303, '/home');
	}

	if (!user && !isPublicRoute) {
		throw redirect(303, '/member');
	}
	
	return {
		user: user || null
	};
};
