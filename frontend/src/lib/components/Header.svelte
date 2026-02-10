<!-- @component Header組件，用於顯示頁面標題和返回連結。
@props
```
title: 		標題文字
backUrl: 	返回連結URL，預設為'/home
backLabel: 	返回連結文字，預設為'返回首頁
icon: 		可選的圖示
```
 -->
<script lang="ts">
	import type { Snippet } from 'svelte';

	interface Props {
        /**
         * 標題文字
         */
		title: string;
        /**
         * 返回連結文字
         * @default '返回首頁'
         */
		backLabel?: string;
		icon?: Snippet;
	}

	let { title, backLabel = '回上一頁', icon }: Props = $props();
</script>

<header class="bg-white shadow-sm border-b border-gray-200">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
		<div class="flex items-center justify-between">
			<div class="flex items-center space-x-4">
				<button onclick={() => window.history.back()} class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-200 group cursor-pointer">
					<svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
					</svg>
					<span class="font-medium">{backLabel}</span>
				</button>
			</div>

			<h1 class="text-2xl font-bold text-gray-900 flex items-center">
				{#if icon}
					{@render icon()}
				{/if}
				{title}
			</h1>

			<div class="w-32"></div>
		</div>
	</div>
</header>
