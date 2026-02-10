<script lang="ts">
	import type { ErrorCodeDialog } from '$lib/api.types';
	let { error, errorCategory }: ErrorCodeDialog = $props();
</script>

<div class="space-y-6">
	<!-- 基本資訊 -->
	<div class="grid grid-cols-2 gap-4">
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">故障代碼</span>
			<span class="font-bold text-xl text-red-600">{error?.errorCode}</span>
		</div>
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">分類</span>
			<div class="flex items-center gap-2">
				<span class="font-medium text-gray-900">{errorCategory === 'control' ? 'GECB' : 'GDCB'}</span>
				<span class="text-gray-400">/</span>
				<span class="font-medium text-gray-900">{error?.groupName}</span>
			</div>
		</div>
	</div>

	<!-- 故障訊息 -->
	<div>
		<h4 class="text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
			<svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
			故障訊息
		</h4>
		<div class="p-4 bg-blue-50 rounded-xl border border-blue-100 text-blue-900 font-medium">
			{error?.errorMessage}
		</div>
	</div>

	<!-- 備註/詳細說明 -->
	{#if error?.note}
		<div>
			<h4 class="text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
				<svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
				</svg>
				詳細說明
			</h4>
			<div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-gray-600 leading-relaxed whitespace-pre-wrap max-h-60 overflow-y-auto">
				{error?.note}
			</div>
		</div>
	{/if}
</div>
