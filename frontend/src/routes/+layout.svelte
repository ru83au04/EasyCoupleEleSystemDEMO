<script lang="ts">
	import '../app.css';
	import favicon from '$lib/assets/favicon.svg';
	import { globalModal } from '$lib/state/globalModal.svelte';
	import Dialog from '$lib/components/Dialog.svelte';

	let { children, data } = $props();
	const user = $derived(data.user);
	const homeLink = $derived(user ? '/home' : '/');
	const memberLink = $derived(user ? '/member/profile' : '#');
	const preparing = () => {
		globalModal.systemDialog('info', '功能開發中', '此功能尚在開發中，敬請期待！');
	}
</script>

<svelte:head>
	<link rel="icon" href={favicon} />
	<title>Elevator System</title>
</svelte:head>

<nav class="p-4 bg-gray-800 text-white flex justify-between items-center">
	<ul class="flex space-x-4">
		<li><a href={homeLink}>首頁</a></li>
		<li><a href="#" onclick={preparing}>會員資料</a></li>
		<li><a href="#" onclick={preparing}>聯絡我們</a></li>
	</ul>

	<!-- Right side content -->
	<div class="flex items-center space-x-4">
		{#if user}
			<span class="text-sm text-gray-300">歡迎, {user.realName ?? user.username}</span>

			<form method="POST" action="/logout" class="inline">
				<button
					type="submit"
					class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2"
				>
					<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path
							stroke-linecap="round"
							stroke-linejoin="round"
							stroke-width="2"
							d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
						/>
					</svg>
					<span>登出</span>
				</button>
			</form>
		{:else}
			<!-- Login link for non-authenticated users -->
			<a
				href="/member"
				class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2"
			>
				<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path
						stroke-linecap="round"
						stroke-linejoin="round"
						stroke-width="2"
						d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
					/>
				</svg>
				<span>登入</span>
			</a>
		{/if}
	</div>
</nav>

<Dialog 
	open={globalModal.isOpen}
	title={globalModal.title}
	component={globalModal.component ?? undefined}
	componentProps={globalModal.props}
	onClose={() => globalModal.close()}
/>

{@render children?.()}
