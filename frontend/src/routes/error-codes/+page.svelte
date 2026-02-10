<!-- @page 故障碼列表頁面
@route /error-codes
@description 
	1. 顯示所有故障碼
	2. 提供篩選與搜尋功能
	3. 可查看故障碼詳細資訊
 -->
<script lang="ts">
	import type { PageData } from './$types';
	import type { ErrorCodesIndexResponse, ErrorCode } from '$lib/api.types';
	import { VIEW_REGISTRY } from '$lib/config/modalRegistry';
	import Header from '$lib/components/Header.svelte';
	import Dialog from '$lib/components/Dialog.svelte';

	// 故障碼分組對應名稱
	const KEY_TRANSLATIONS: Record<string, string> = {
		control: 'GECB',
		drive: 'GDCB'
	};
	/**
	 * 每次加載的故障碼顯示數量
	 * */
	const LOAD_INCREMENT = 50;

	let { data }: { data: PageData } = $props();
	let filterGroups = $state(0);
	let searchParams = $state('');
	/**
	 * 當前顯示的故障碼數量
	 */
	let itemDisplay = $state(50);
	let errorCodeDetail: ErrorCode | null = $state(null);
	let showErrorDialog = $state(false);
	const apiData: ErrorCodesIndexResponse = $derived(data?.apiData ?? { totalErrors: 0, groups: { control: [], drive: [] }, errors: [] });
	const errors = $derived(apiData.errors);
	const groups = $derived(apiData.groups);
	/**
	 * 後端取得資料，經過篩選及搜尋後的故障碼列表
	 */
	const errorList = $derived(() => {
		let data = errors;

		if (filterGroups) {
			data = data.filter((error) => error.groupId === filterGroups);
		}
		if (searchParams) {
			const lowerSearch = searchParams.toLowerCase();
			data = data.filter((error) => error.errorCode.toLowerCase().includes(lowerSearch) || error.errorMessage.toLowerCase().includes(lowerSearch));
		}

		return data;
	});
	const errorCount = $derived(errorList().length);
	/**
	 * 故障碼列表的顯示內容
	 * 1. 對 errorList做切片處理
	 * 2. 分段加載顯示，單次加載 LOAD_INCREMENT數量
	 */
	const displayErrors = $derived(() => {
		return errorList().slice(0, itemDisplay);
	});

	// 實現無限捲動
	/**
	 * sentinlElement: 加載錨點
	 */
	let sentinelElement: HTMLDivElement | undefined = $state();

	$effect(() => {
		errorList();
		itemDisplay = LOAD_INCREMENT;
	});

	$effect(() => {
		if (!sentinelElement) {
			return;
		}

		errorList();
		/**
		 * 監視器實例，監測是否需要再加載更多數據，使用 effect進行設置與銷毀
		 */
		const observer = new IntersectionObserver(
			(entries) => {
				if (entries[0].isIntersecting) {
					if (itemDisplay < errorList().length) {
						itemDisplay += LOAD_INCREMENT;
					}
				}
			},
			{
				threshold: 1.0
			}
		);

		observer.observe(sentinelElement);

		return () => {
			observer.disconnect();
		};
	});

	/**
	 * Noah 2025-12-31
	 * 點擊清單內容時，在 Dialog顯示故障碼詳細內容
	 */
	const checkErrorDetail = (error: ErrorCode) => {
		errorCodeDetail = error;
		showErrorDialog = true;
	};
</script>

<div class="min-h-screen bg-linear-to-br from-blue-50 to-indigo-100">
	<Header title="故障碼查詢" />

	<Dialog 
		open={showErrorDialog} 
		title="故障碼詳情" 
		onClose={() => {showErrorDialog = false;}}
		component={VIEW_REGISTRY.errorCode}
		componentProps={{ error: errorCodeDetail, errorCategory: errorCodeDetail?.parentGroup ?? 'N/A' }}
	/>	
	<!-- 主要內容 -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
		<!-- 篩選、搜尋操作區塊 -->
		<div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 mb-8">
			<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
				<!-- 篩選欄位 -->
				<div class="flex flex-col">
					<label for="group-filter" class="text-sm font-semibold text-gray-700 mb-3">篩選類別</label>
					<div class="relative">
						<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
							<svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
							</svg>
						</div>
						<select id="group-filter" bind:value={filterGroups} class="custom-select w-full pl-11 pr-10 py-3 bg-white border-2 border-gray-200 rounded-xl text-gray-900 font-medium shadow-sm hover:border-gray-400 focus:border-gray-500 focus:ring-4 focus:ring-gray-100 transition-all duration-200 cursor-pointer">
							<option value={0} class="default-option">全部類別</option>
							{#each Object.entries(groups) as [key, group]}
								<optgroup label="━━ {KEY_TRANSLATIONS[key] || key} ━━" class="optgroup-style">
									{#each Array.isArray(group) ? group : [] as item}
										<option value={item.id} class="option-item">{item.name}</option>
									{/each}
								</optgroup>
							{/each}
						</select>
					</div>
				</div>

				<!-- 搜尋欄位 -->
				<div class="flex flex-col">
					<label for="search-input" class="text-sm font-semibold text-gray-700 mb-3">搜尋故障碼</label>
					<div class="relative">
						<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
							<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
							</svg>
						</div>
						<input id="search-input" bind:value={searchParams} type="text" placeholder="輸入故障碼或故障名稱" class="w-full pl-11 pr-4 py-3 bg-white border-2 border-gray-200 rounded-xl text-gray-900 font-medium shadow-sm hover:border-gray-400 focus:border-gray-500 focus:ring-4 focus:ring-gray-100 transition-all duration-200" />
					</div>
				</div>

				<!-- 故障碼筆數 -->
				<div class="flex flex-col">
					<span class="text-sm font-semibold text-gray-700 mb-3">資料統計</span>
					<div class="flex items-center justify-center h-[50px] bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl">
						<p class="text-lg font-semibold text-gray-700">
							總共有 <span class="text-2xl font-bold text-blue-600">{errorCount}</span> 筆資料
						</p>
					</div>
				</div>
			</div>
		</div>

		<!-- 故障碼列表 -->
		<div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mb-8">
			<table class="min-w-full divide-y div ide-gray-200">
				<thead class="bg-gray-50">
					<tr>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> 故障碼 </th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> 分類 </th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> 子分類 </th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"> 訊息 </th>
					</tr>
				</thead>
				<tbody class="bg-white divide-y divide-gray-200">
					{#each displayErrors() as error}
						<tr class="hover:bg-gray-50 transition-colors duration-150 cursor-pointer" onclick={() => checkErrorDetail(error)}>
							<td class="px-6 py-4 whitespace-nowrap">
								<p class="text-red-600 font-semibold hover:text-red-800">
									{error.errorCode}
								</p>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {error.parentGroup === 'control' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'}">
									{error.parentGroup === 'control' ? 'GECB' : 'GDCB'}
								</span>
							</td>
							<td class="px-6 py-4 whitespace-nowrap">
								<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
									{error.groupName}
								</span>
							</td>
							<td class="px-6 py-4">
								<span class="text-gray-900">
									{error.errorMessage}
								</span>
							</td>
						</tr>
					{/each}
				</tbody>
			</table>

			<!-- NOTE: 動態加載資料時顯示通知 -->
			{#if itemDisplay < errorList().length}
				<div bind:this={sentinelElement} class="py-4 text-center text-gray-500 text-sm">資料加載中...</div>
			{/if}
		</div>

		<!-- Empty State -->
		{#if errorList().length === 0}
			<div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-12 text-center">
				<div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
					<svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
					</svg>
				</div>
				<h3 class="text-xl font-bold text-gray-900 mb-3">找不到符合的故障碼資料</h3>
				<p class="text-gray-600">請調整篩選條件或搜尋關鍵字</p>
			</div>
		{/if}
	</main>
</div>
