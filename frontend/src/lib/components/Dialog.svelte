<!-- @component Dialog組件，用於顯示詳細的彈出視窗
@props
```
open:       	是否打開彈出視窗
title:      	彈出視窗的標題
onClose:   		關閉彈出視窗的回調函數
component:    	彈出視窗的內容
componentProps:	彈出視窗的操作按鈕
footer:    		彈出視窗的底部內容
```
 -->
<script lang="ts" generics="T extends Record<string, any>">
	import type { Component, Snippet } from 'svelte';
	import { fade, scale } from 'svelte/transition';

	let {
		open = false,
		title,
		onClose,
		component: ViewComponent,
		componentProps,
		footer
	} = $props<{
		open: boolean;
		title: string;
		onClose?: () => void;
		component?: Component<T>;
		componentProps?: T;
		footer?: Snippet;
	}>();

	function handleBackdropClick(e: MouseEvent) {
		if (e.target === e.currentTarget) {
			onClose?.();
		}
	}

	function handleBackdropKeydown(e: KeyboardEvent) {
		if (e.key === 'Escape') {
			onClose?.();
		}
	}
</script>

{#if open}
	<!-- Backdrop -->
	<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm" onclick={handleBackdropClick} onkeydown={handleBackdropKeydown} transition:fade={{ duration: 200 }} role="dialog" aria-modal="true" tabindex="-1">
		<!-- Modal Panel -->
		<div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden transform transition-all" transition:scale={{ duration: 200, start: 0.95 }}>
			<!-- Header -->
			<div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
				<h3 class="text-lg font-bold text-gray-900">
					{title}
				</h3>
				<button onclick={onClose} class="text-gray-400 hover:text-gray-500 transition-colors p-1 rounded-full hover:bg-gray-100" aria-label="Close">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
					</svg>
				</button>
			</div>

			<!-- Content -->
			<div class="p-6 overflow-y-auto">
				{#if ViewComponent}
					<ViewComponent {...componentProps} />
				{/if}
			</div>

			<!-- Footer -->
			{#if footer}
				<div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3 shrink-0">
					{@render footer()}
				</div>
			{/if}
		</div>
	</div>
{/if}
