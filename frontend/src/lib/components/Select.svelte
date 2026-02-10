<!-- @component Select組件，單選式下拉選單，支援搜尋功能
@props
```
value:          選中的值，綁定用
options:        選項陣列，使用 SelectOption[]
label:          選單標籤文字
placeholder:    輸入框佔位文字，預設為'請選擇'
id:             選項的 id，預設為隨機產生
isEditing:      是否處於編輯模式，預設為 true
name:           隱藏的 input 欄位名稱，用於表單提交
onchange:       選項變更時的回調
searchable:     是否啟用搜尋功能，預設為 false
```
  -->
<script lang="ts">
    import type { HTMLInputAttributes } from 'svelte/elements';
    import type { SelectOption } from '$lib/api.types';
    import { slide } from 'svelte/transition';
    import { cubicOut } from 'svelte/easing';

    let {
        value = $bindable(),
        options = [],
        label = '',
        placeholder = '請選擇',
        class: className,
        id = 'select-' + Math.random().toString(36).slice(2, 11),
        isEditing = true,
        name,
        onchange,
        searchable = false,
        ...rest
    }: HTMLInputAttributes & {
        value?: string | number;
        options?: SelectOption[];
        label?: string;
        placeholder?: string;
        id?: string;
        isEditing?: boolean;
        name?: string;
        searchable?: boolean;
    } = $props();

    let isOpen = $state(false);
    let searchTerm = $state('');
    let containerElement: HTMLDivElement;

    // 判斷是否有選中值 (0 或空字串視為未選中)
    let hasValue = $derived(value !== 0 && value !== '' && value !== null && value !== undefined);

    // 當 options 改變且目前的 value 不在新的 options 中時，重置 value 為 0
    $effect(() => {
        if (hasValue && !options.some((o) => o.id === value)) {
            resetValue();
        }
    });

    // 同步 value 到 searchTerm
    $effect(() => {
        const selectedOption = options.find((o) => o.id == value);
        if (selectedOption) {
            searchTerm = selectedOption.name;
        } else if (!hasValue) {
            if (!isOpen) {
                searchTerm = '';
            }
        }
    });

    let filteredOptions = $derived(searchable ? options.filter((option) => option.name.toLowerCase().includes(searchTerm.toLowerCase())) : options);
    
    // 統一處理重置邏輯
    function resetValue() {
        value = 0; // 或者 ''，視您的 id 型別而定
        searchTerm = '';
        if (typeof onchange === 'function') {
            // @ts-ignore
            onchange({ currentTarget: { value: 0 } });
        }
    }

    // 新增：處理清除按鈕點擊
    function handleClear(e: MouseEvent) {
        e.stopPropagation(); // 防止觸發外層的點擊事件（避免打開下拉選單）
        resetValue();
        isOpen = false; // 清除後通常關閉選單，或者保持開啟也可以，看需求
    }

    function handleSelect(option: SelectOption) {
        if (value !== option.id) {
            value = option.id;
            searchTerm = option.name;
            if (typeof onchange === 'function') {
                // @ts-ignore
                onchange({ currentTarget: { value: option.id } });
            }
        }
        isOpen = false;
    }

    function handleInput(e: Event) {
        if (!searchable) return;
        const target = e.target as HTMLInputElement;
        searchTerm = target.value;
        isOpen = true;

        if (searchTerm === '') {
            if (hasValue) {
                resetValue();
            }
        }
    }

    function handleClickOutside(event: MouseEvent) {
        if (containerElement && !containerElement.contains(event.target as Node)) {
            isOpen = false;
            const selectedOption = options.find((o) => o.id == value);
            if (selectedOption) {
                searchTerm = selectedOption.name;
            } else {
                searchTerm = '';
            }
        }
    }
</script>

<svelte:window onclick={handleClickOutside} />

<div class="flex flex-col gap-1.5" bind:this={containerElement}>
    {#if label}
        <label for={id} class="text-sm font-semibold text-gray-700">
            {label}
        </label>
    {/if}

    {#if name}
        <input type="hidden" {name} {value} />
    {/if}

    {#if isEditing}
        <div class="relative">
            <input
                {id}
                type="text"
                class="w-full rounded-xl border-2 border-gray-200 bg-white py-3 pl-4 pr-16 font-medium text-gray-900 shadow-sm transition-all duration-200 hover:border-gray-400 focus:border-gray-500 focus:ring-4 focus:ring-gray-100 disabled:bg-gray-100 {className} {searchable ? '' : 'cursor-pointer caret-transparent'}"
                {placeholder}
                value={searchTerm}
                oninput={handleInput}
                onfocus={() => {
                    isOpen = true;
                    if (searchable) {
                        searchTerm = '';
                    }
                }}
                readonly={!searchable}
                autocomplete="off"
                {...rest}
            />

            <div class="absolute inset-y-0 right-0 flex items-center pr-3 gap-1">
                {#if hasValue && !rest.disabled}
                    <button
                        type="button"
                        onclick={handleClear}
                        class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none rounded-full hover:bg-gray-100 transition-colors"
                        aria-label="清除選項"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                {/if}

                <div class="pointer-events-none text-gray-500">
                    <svg class="h-5 w-5 transition-transform duration-300 ease-in-out {isOpen ? 'rotate-180' : ''}" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            {#if isOpen}
                <div class="absolute z-20 mt-2 max-h-60 w-full overflow-auto rounded-xl border-2 border-gray-100 bg-white py-2 shadow-xl ring-1 ring-black ring-opacity-5 focus:outline-none" transition:slide={{ duration: 250, easing: cubicOut }}>
                    {#if filteredOptions.length === 0}
                        <div class="px-4 py-3 text-sm text-gray-500 text-center">查無選項</div>
                    {:else}
                        {#each filteredOptions as option}
                            <button type="button" class="w-full px-4 py-2.5 text-left text-sm transition-colors duration-150 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none {option.id === value ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700'}" onclick={() => handleSelect(option)}>
                                {option.name}
                            </button>
                        {/each}
                    {/if}
                </div>
            {/if}
        </div>
    {:else}
        <div class="rounded-xl border-2 border-transparent px-4 py-3">
            <p class="text-lg font-medium text-gray-900">
                {options.find((option) => option.id === value)?.name ?? '-'}
            </p>
        </div>
    {/if}
</div>