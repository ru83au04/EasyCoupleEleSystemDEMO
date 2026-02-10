import type { PageServerLoad } from './$types';
import { BASE_API_URL } from '$env/static/private';

export const load: PageServerLoad = async ({ fetch, locals, cookies }) => {
	const user = locals.user;
	try {
		const response = await fetch(`${BASE_API_URL}/v1/errors`, {
			method: 'GET',
			headers: {
				'Content-Type': 'application/json'
			}
		});

		if (response.ok) {
			const data = await response.json();
			return {
				userInfo: user,
				apiData: data?.data || {}
			};
		} else {
			return {
				userInfo: user,
				apiData: {},
			}
		}
	} catch (error) {
		console.error('API收送錯誤', error);
		throw new Error('無法取得故障碼清單，請稍後再試。');
	}


	// TODO: 針對不同的HTTP狀態碼拋出不同的錯誤訊息已顯示錯誤畫面
	// if (response.status === 401) {
	// 	throw new Error('Unauthorized');
	// }

	// if (response.status === 403) {
	// 	throw new Error('Forbidden');
	// }

	// if (response.status === 404) {
	// 	throw new Error('Not Found');
	// }

	// if (response.status === 500) {
	// 	throw new Error('Internal Server Error');
	// }
};
