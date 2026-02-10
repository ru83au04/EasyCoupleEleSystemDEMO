import { env } from '$env/dynamic/private';
import type { Handle, HandleFetch } from '@sveltejs/kit';

/**
 * 驗證 cookie 中儲存的 token是否有效
 * @param token cookie中儲存的 token
 * @returns
 */
async function validateToken(token: string) {
	try {
			const response = await fetch(`${env.BASE_API_URL}/v1/auth/me`, {
			method: 'GET',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'Cookie': `ec-es-token=${token}`
			}
		});

		if (response.ok) {
			const data = await response.json();
			return data.data.user;
		}
	} catch (error) {
		console.error('Token 驗證失敗:', error);
	}

	return null;
}
/**
 * 設定要傳給瀏覽器的標頭
 * @param response 後端回傳的 response
 * @returns 
 */
async function setHeaders(response: Response) {
	response.headers.set('X-Content-Type-Options', 'nosniff');
	response.headers.set('X-Frame-Options', 'SAMEORIGIN');
	response.headers.set('X-XSS-Protection', '1; mode=block');
	response.headers.set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
	response.headers.set('Referrer-Policy', 'no-referrer');
	return response;
}
/**
 * 全域請求處理器
 * @param param0 
 * @returns 
 */
export const handle: Handle = async ({ resolve, event }) => {
	const token = event.cookies.get('ec-es-token');
	event.locals.user = null;

	if (token) {
		let user = await validateToken(token);
		if (user) {
			event.locals.user = user;
		} else {
			event.cookies.delete('ec-es-token', { path: '/', httpOnly: true, secure: true });
		}
	}

	const response = await resolve(event);
	await setHeaders(response);

	return response;
};
/**
 * 發送 HTTP前的處理
 * @param param0 
 * @returns 
 */
export const handleFetch: HandleFetch = async ({ request, fetch, event }) => {
	if (request.url.includes('/v1/')) { // 只針對後端 API
        const cookies = event.request.headers.get('cookie');
        if (cookies) {
            request.headers.set('cookie', cookies);
        }
    }
	return fetch(request, {credentials: 'include'});
};