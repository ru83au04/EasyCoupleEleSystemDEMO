<script lang="ts">
	import { globalModal } from '$lib/state/globalModal.svelte';
</script>
<!-- Elevator Management Dashboard -->
<div class="min-h-screen bg-linear-to-br from-blue-50 to-indigo-100 flex flex-col">
	<!-- Header with Back Button -->
	<header class="relative py-6 px-4 sm:px-6 lg:px-8"></header>

	<!-- Main Content -->
	<main class="grow flex items-center justify-center px-4 sm:px-6 lg:px-8 -mt-6">
		<div class="max-w-4xl w-full">
			<!-- Function Grid -->
			<div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
				<!-- 故障碼查詢 -->
				<a href="/error-codes" class="group bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 hover:border-red-200">
					<div class="text-center">
						<div class="w-20 h-20 mx-auto bg-linear-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:shadow-xl transition-shadow duration-300">
							<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.866-.833-2.635 0L4.178 16.5c-.77.833.192 2.5 1.732 2.5z" />
							</svg>
						</div>
						<h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-red-600 transition-colors duration-200">故障碼查詢</h3>
						<p class="text-gray-600 leading-relaxed">查詢電梯故障代碼，獲取詳細的故障描述和解決方案建議</p>
					</div>
				</a>

				<!-- 設定查詢 -->
				<a href="#" onclick={() => globalModal.systemDialog('info', '功能開發中', '此功能尚在開發中，敬請期待！')} class="group bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 hover:border-blue-200">
					<div class="text-center">
						<div class="w-20 h-20 mx-auto bg-linear-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:shadow-xl transition-shadow duration-300">
							<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path
									stroke-linecap="round"
									stroke-linejoin="round"
									stroke-width="2"
									d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
								/>
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
							</svg>
						</div>
						<h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-200">設定查詢</h3>
						<p class="text-gray-600 leading-relaxed">查看和管理電梯系統設定參數</p>
					</div>
				</a>

				<!-- 工地查詢 -->
				<a href="/addresses" class="group bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 hover:border-green-200">
					<div class="text-center">
						<div class="w-20 h-20 mx-auto bg-linear-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:shadow-xl transition-shadow duration-300">
							<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
							</svg>
						</div>
						<h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors duration-200">工地查詢</h3>
						<p class="text-gray-600 leading-relaxed">查看所有工地的詳細資訊與電梯清單</p>
					</div>
				</a>

				<!-- 試車報告 -->
				<a href="/balance" class="group bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 hover:border-purple-200">
					<div class="text-center">
						<div class="w-20 h-20 mx-auto bg-linear-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:shadow-xl transition-shadow duration-300">
							<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
							</svg>
						</div>
						<h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-200">載重測試報告</h3>
						<p class="text-gray-600 leading-relaxed">查閱或記錄電梯載重測試結果</p>
					</div>
				</a>
			</div>
		</div>
	</main>

	<!-- Footer -->
	<footer class="py-6 px-4 text-center text-gray-600 border-t border-gray-200 bg-white/50 backdrop-blur-sm">
		<p class="text-sm">&copy; 2025 電梯管理系統. 保留所有權利.</p>
	</footer>
</div>
