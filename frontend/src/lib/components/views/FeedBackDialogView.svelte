<script lang="ts">
	/**
	 * FeedBackDialogView.svelte
	 * 用於顯示操作結果回饋的視圖組件
	 * 支援成功、錯誤、警告、資訊等不同狀態的顯示
	 */

	// 定義回饋類型
	type FeedbackType = 'success' | 'error' | 'warning' | 'info';

	// 定義 Props
	let {
		type = 'info',
		title,
		message
	} = $props<{
		type: FeedbackType;
		title: string;
		message?: string;
	}>();

	// 根據類型取得對應的樣式設定
	const styles = {
		success: {
			bg: 'bg-green-50',
			border: 'border-green-100',
			text: 'text-green-900',
			subText: 'text-green-700',
			iconBg: 'bg-green-100',
			iconText: 'text-green-600',
			iconPath: 'M5 13l4 4L19 7' // Check
		},
		error: {
			bg: 'bg-red-50',
			border: 'border-red-100',
			text: 'text-red-900',
			subText: 'text-red-700',
			iconBg: 'bg-red-100',
			iconText: 'text-red-600',
			iconPath: 'M6 18L18 6M6 6l12 12' // X
		},
		warning: {
			bg: 'bg-yellow-50',
			border: 'border-yellow-100',
			text: 'text-yellow-900',
			subText: 'text-yellow-700',
			iconBg: 'bg-yellow-100',
			iconText: 'text-yellow-600',
			iconPath: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' // Exclamation Triangle
		},
		info: {
			bg: 'bg-blue-50',
			border: 'border-blue-100',
			text: 'text-blue-900',
			subText: 'text-blue-700',
			iconBg: 'bg-blue-100',
			iconText: 'text-blue-600',
			iconPath: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' // Info Circle
		}
	};

	// 取得當前類型的樣式
	let currentStyle = $derived(styles[type as FeedbackType]);
</script>

<div class="space-y-6">
	<!-- 主要狀態區塊 -->
	<div class={`flex flex-col items-center justify-center p-8 rounded-2xl border text-center ${currentStyle.bg} ${currentStyle.border}`}>
		<!-- Icon -->
		<div class={`mb-4 p-4 rounded-full ${currentStyle.iconBg} ${currentStyle.iconText}`}>
			<svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d={currentStyle.iconPath} />
			</svg>
		</div>

		<!-- Title -->
		<h3 class={`text-xl font-bold mb-2 ${currentStyle.text}`}>
			{title}
		</h3>

		<!-- Message (Optional) -->
		{#if message}
			<p class={`text-base ${currentStyle.subText} whitespace-pre-wrap`}>
				{message}
			</p>
		{/if}
	</div>
</div>
