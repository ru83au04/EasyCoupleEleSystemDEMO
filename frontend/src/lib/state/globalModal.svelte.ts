import FeedBackDialogView from '$lib/components/views/FeedBackDialogView.svelte';
import type { Component } from 'svelte';

class GlobalModalState {
    // 🌟 使用 $state 定義響應式變數
    isOpen = $state(false);
    title = $state('');
    component = $state<Component<any> | null>(null);
    props = $state<Record<string, any> | undefined>(undefined);

    // 開啟方法：直接修改屬性，不需要 .update()
    open<T extends Record<string, any>>(title: string, component: Component<T>, props?: T) {
        this.title = title;
        this.component = component as Component<any>;
        this.props = props;
        this.isOpen = true;
    }

    // 關閉方法
    close() {
        this.isOpen = false;
        // 選擇性：關閉後清空內容，避免下次打開閃爍
        setTimeout(() => {
            this.component = null;
            this.props = undefined;
        }, 300);
    }

    systemDialog(type: string,title: string, message: string) {
        this.open('系統通知', FeedBackDialogView, { type: type as any, title, message });
    }
}

// 匯出一個單例 (Singleton)
export const globalModal = new GlobalModalState();