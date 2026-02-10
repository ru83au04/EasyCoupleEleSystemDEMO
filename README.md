# 功能說明
- 該頁面以清單列表展示所有故障碼
- 透過下拉選單可根據故障碼分類做清單的篩選
- 透過搜尋框可針對所有欄位做關鍵字搜尋

# CI4後端
## 資料庫
- 使用 `atabase/Migration`建立基礎表單
- 建立 `ErroListSeeder`，Seeder中使用 `FileService`，將資料的 `db_error_list.csv`內容轉換對應資料庫欄位後，透過 model批次存入資料庫
- 台灣縣市資料與行政區以同樣方式建立資料庫資料
## 基礎設定
- 會員系統使用 `Shield`套件，該套件使用 RBAC架構管理操作權限
- `app/Config/AuthGroups`中設定角色與權限
- 建立 `CookieAuthFilter`，用來取出 cookie中的 token寫入 header，方便套件的 tokens Filter做 token的驗證
- Routes路由表中，使用 Filter做路徑訪問的限制
## 頁面訪問
- 為方便統一例外與請求的處理、回傳，建立 `ApiBaseController`作為 Controller的基類，內部定義兩個主要 function
  - safeRun: 設定 try-catch區塊，所有的業務邏輯統一在該方法中執行，該 function可以統一設定處理 Exception的方法
  - sendResponse: 統一回傳給前端的請求結果(envelope)，方便前端統一接收回應方法
- 針對專案內容自定義 Exception，後續將依據需求細分增加
- 使用 `Assert`作業務邏輯結果判讀，並根據斷言內容拋出自定義 Exception物件，統一在 Service中對業務處理結果的驗證方式
## 其他細節
- 前、後端資料傳遞使用 `DTO`，資料庫的讀、寫使用 `Entity`，補強型別判斷與使用
- 建立 `SelectOptionDTO`，將所有要用來建立下拉選單資料統一格式回傳給前端，前端可以統一格式建立下拉選單
- 除了在 Entity中使用 `map`做資料庫欄位與屬性名稱的對應轉換外，在未設計多國語言的情境下，建立翻譯指定資料內容的 `helper`，減少前端對資料的處理，可專注於如何渲染與顯示

# SvelteKit前端
- 使用 BFF設計
- 前端路由是直接以目錄做切分，所有的頁面都分類在 `routes`目錄中
- 所有畫面的排版與風格皆使用 AI產生
## BFF設計
- 遵照框架建議設計，頁面首次加載所需內容，在 `+page.server.ts`中的 `load function`處理，表單提交則由 `Actions function`處理，預計後續導入 `superform + zod`優化表單處理
- `hooks.server.ts`層負責處理使用者資料的全域儲存，以及請求發送前、後的的處理，包含設定標頭、驗證 token等
- `layout.server.ts`層處理路徑訪問的重導
- 如果 Client端(+page.svelte)需要動態發送 API則需透過 `+server.ts`處理
## +layout.svelte
- 放入 Dialog組件，使所有頁面都可以透過該組件做 Alert顯示
## error-codes/+page.svelte
- 目前資料量不大，為提升使用者體驗，首次載入頁面會一次性向後端取得所有故障碼內容
- 使用 `effect`設計清單無限捲動的動態加載
- 使用 `effect`做下拉選單與搜尋框的資料篩選
## component
- 將頁面通用部分拆分為組件，如下拉選單、輸入框...等，複用同時也能確保風格的統一
- Dialog組件可針對不同顯示內容自定義合適的排版
- Dialog除了個別頁面中的資訊顯示外，全域的系統提(警)示也使用該組件，另外撰寫全域呼叫的方法