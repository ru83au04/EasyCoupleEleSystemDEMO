<script lang="ts">
	import type { RepairHistoryForElevator } from '$lib/api.types';

	let repairDetail: RepairHistoryForElevator | null = $props();
</script>

<div class="space-y-6">
	<!-- 基本資訊 -->
	<div class="grid grid-cols-2 gap-4">
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">維修結果</span>
			<span class="font-bold text-xl {repairDetail?.status === '已完成' ? 'text-green-600' : repairDetail?.status === '處理中' ? 'text-yellow-600' : 'text-red-600'}">{repairDetail?.status}</span>
		</div>
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">故障碼</span>
			<div class="flex items-center gap-2">
				<span class="font-medium text-gray-900">{repairDetail?.errorCode}</span>
				<span class="text-gray-400">/</span>
				<span class="font-medium text-gray-900">{repairDetail?.groupName}</span>
			</div>
		</div>
	</div>
	<div class="grid grid-cols-2 gap-4">
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">發生時間</span>
			<span class="font-medium text-gray-900">{repairDetail?.date}</span>
		</div>
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
			<span class="text-sm text-gray-500 block mb-1">紀錄者</span>
			<span class="font-medium text-gray-900">{repairDetail?.userName}</span>
		</div>
	</div>

	<!-- 備註/詳細說明 -->
	<div>
		<h4 class="text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
			<svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
			</svg>
			詳細說明
		</h4>
		<div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-gray-600 leading-relaxed whitespace-pre-wrap">
			{repairDetail?.result === null ? '未紀錄維修結果' : repairDetail?.result}
		</div>
	</div>
</div>
