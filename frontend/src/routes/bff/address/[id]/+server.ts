import type { RequestHandler } from '@sveltejs/kit';
import { BASE_API_URL } from '$env/static/private';
import { json } from '@sveltejs/kit';

export const GET: RequestHandler = async ({ params, fetch }) => {
    const { id } = params;

    try {
        const response = await fetch(`${BASE_API_URL}/v1/addresses/${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            return json({ error: `載入失敗: ${response.status}` }, { status: response.status });
        }

        const data = await response.json();
        return json(data?.data);
    } catch (err: any) {
        return json({ error: `載入失敗: ${err.message}` }, { status: 500 });
    }
};