<!-- @component Button組件，用於顯示可編輯、保存或取消的按鈕
@props
```
children:   按鈕內的內容
variant:    按鈕的樣式，basic | edit | save | cancel，預設為 basic
class:      額外的CSS類別
```
 -->
<script lang="ts">
    import type { HTMLButtonAttributes } from 'svelte/elements';
    let { 
        children, 
        variant = 'basic', 
        class: className,
        ...rest
    }: HTMLButtonAttributes & { variant?: 'basic' | 'edit' | 'save' | 'cancel'} = $props();

    // 樣式邏輯
    const baseStyles = "px-4 py-2 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2";
    const variantStyles = {
        basic: "",
        edit: "bg-blue-500 hover:bg-blue-600 text-white",
        save: "bg-green-500 hover:bg-green-600 text-white",
        cancel: "bg-red-500 hover:bg-red-600 text-white"
    }[variant];
</script>

<button 
    class="{baseStyles} {variantStyles} {className}"
    {...rest}
>
    {@render children?.()}
</button>