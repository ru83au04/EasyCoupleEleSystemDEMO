<script lang="ts">
	import type { HTMLInputAttributes } from 'svelte/elements';
	let { children, class: className, value = $bindable(), label = '', type = 'text', isEditing = true, id = 'input-' + Math.random().toString(36).slice(2, 11), ...rest }: HTMLInputAttributes & { value?: string | number; label: string; type?: string; isEditing?: boolean; id?: string } = $props();
</script>

<div class="flex flex-col gap-1.5">
	{#if label}
		<label for={id} class="text-sm font-semibold text-gray-700">
			{label}
		</label>
	{/if}
	{#if isEditing}
		<input {id} {type} step={type === 'number' ? '0.01' : undefined} placeholder="請輸入{label}" bind:value class="w-full rounded-xl border-2 border-gray-200 bg-white py-3 px-4 font-medium text-gray-900 shadow-sm transition-all duration-200 hover:border-gray-400 focus:border-gray-500 focus:ring-4 focus:ring-gray-100 disabled:bg-gray-100 {className}" {...rest} />
	{:else}
		<div class="py-3 px-4 rounded-xl border-2 border-transparent">
			<p class="text-lg font-medium text-gray-900">
				{value ?? '-'}
			</p>
		</div>
	{/if}
</div>
