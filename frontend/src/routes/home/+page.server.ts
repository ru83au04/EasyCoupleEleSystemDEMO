import type { Actions, PageServerLoad } from './$types';

export const actions: Actions = {
	errorList: async ({ locals }) => {
		// You can access the user information from locals
		const user = locals.user;
    },
    settingList: async ({ locals }) => {
        // You can access the user information from locals
        const user = locals.user;
    },
    customList: async ({ locals }) => {
        // You can access the user information from locals
        const user = locals.user;
    },
    reportList: async ({ locals }) => {
        // You can access the user information from locals
        const user = locals.user;
    }
};

export const load: PageServerLoad = ({ fetch }) => {};
