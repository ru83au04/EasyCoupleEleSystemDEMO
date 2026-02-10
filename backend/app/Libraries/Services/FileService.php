<?php
namespace App\Libraries\Services;
use CodeIgniter\Config\BaseService;

class FileService extends BaseService
{
    protected $filePath = ROOTPATH . 'writable/uploads/files/';
    protected $dataPath = APPPATH . 'Database/Seeds/Data/';

    /**
     * Noah 2025-08-26
     * 建構式，確認存放檔案的目錄存在，若不存在則建立目錄
     */
    public function __construct()
    {
        if (!is_dir($this->filePath)) {
            mkdir($this->filePath, 0755, true);
        }
        if (!is_dir($this->dataPath)) {
            mkdir($this->dataPath, 0755, true);
        }
    }

    /**
     * Noah 2025-08-26
     * - 檢查檔案(writable)是否存在
     *
     * @param string $fileName 檔案名稱
     * @return bool
     */
    public function checkFileExists($fileName): bool
    {
        return file_exists($this->filePath . $fileName);
    }

    /**
     * Noah 2025-08-26
     * - 檢查資料檔案(Seeder/Data)是否存在
     *
     * @param string $fileName 檔案名稱
     * @return bool
     */
    public function checkDataFileExists($fileName): bool
    {
        return file_exists($this->dataPath . $fileName);
    }

    /**
     * Noah 2025-08-26
     * - 刪除檔案(writable)
     *
     * @param string $fileName 檔案名稱
     * @return bool
     */
    public function deleteFile($fileName)
    {
        $filePath = $this->filePath . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    /**
     * Noah 2025-07-29
     * - 取得檔案內容(不編輯)
     *
     * @param string $fileName 檔案名稱
     * @return string|false
     */
    public function getFileContent($fileName): string|bool
    {
        if(!file_exists($this->filePath . $fileName)) {
            throw new \Exception("File not found: " . $fileName);
        }
        return file_get_contents($this->filePath . $fileName, 'r');
    }

    /**
     * Noah 2025-07-29
     * 開啟檔案(不編輯)
     *
     * @param string $fileName 檔案名稱
     * @return resource|false
     */
    public function openFile($fileName)
    {
        $filePath = $this->filePath . $fileName;
        if (!file_exists($filePath)) {
            throw new \Exception("File not found: " . $fileName);
        }
        return fopen($filePath, 'r');
    }

    public function openDataFile($fileName)
    {
        $filePath = $this->dataPath . $fileName;
        if (!file_exists($filePath)) {
            throw new \Exception("File not found: " . $fileName);
        }
        return fopen($filePath, 'r');
    }

    /**
     * Noah 2025-07-29
     * 將 CSV 檔案轉換為關聯陣列
     * 
     * @param string $fileName 檔案名稱
     * @return array
     */
    public function transformCSV($fileName, $header = true): array
    {
        $file = $this->openDataFile($fileName);
        $data = [];
        if($header){
            $headerLine = fgetcsv($file);
            while (($row = fgetcsv($file)) !== false) {
                $data[] = array_combine(array_map([$this, 'removeBOM'], $headerLine), array_map([$this, 'removeBOM'], $row));
            }
        }
        else {
            while (($row = fgetcsv($file)) !== false) {
                $data[] = $row;
            }
        }
        fclose($file);
        return $data;
    }

    /**
     * Noah 2025-08-26
     * 轉換 setting CSV 檔案為陣列
     * 
     * @param string $fileName 檔案名稱
     * @return array
     */
    public function transformCsvSettingVer($fileName): array
    {
        $path = $this->dataPath . $fileName;
        if (!file_exists($path)) {
            throw new \Exception("File not found: " . $fileName);
        }
        $file = fopen($path, 'r');
        $parsed_data = [];
        
        while (($row = fgetcsv($file)) !== false) {
            if (count(array_filter($row)) === 0) {
                continue; // 跳過空行
            }

            // 如果執行到這裡，代表這是有效的數據行
            $parsed_data[] = $row;
        }

        fclose($file);
        return $parsed_data;
    }

    /**
     * Noah 2025-08-17
     * 外部調用方法
     * 轉換 io表成 .csv檔案
     * 
     * @param string $fileName 檔案名稱
     * @param int $start 開始頁碼
     * @param int $end 結束頁碼
     * @return void
     */
    public function convertIoList($fileName, $start, $end): void
    {
        $pdfResult = $this->transIoPdfToCsv($fileName, $start, $end);
        $csvResult = $this->adjustForIoList($pdfResult);
        $newFileName = pathinfo($fileName, PATHINFO_FILENAME) . '_converted.csv';

        $this->saveAsCsv($csvResult, $newFileName);
    }

    /**
     * Noah 2025-08-17
     * 外部調用方法
     * 轉換 setting表成 .csv檔案
     * 
     * @param string $fileName 檔案名稱
     * @param int $start 開始頁碼
     * @param int $end 結束頁碼
     * @return void
     */
    public function convertSettingList($fileName, $start, $end): void
    {
        $pdfResult = $this->transSettingPdfToCsv($fileName, $start, $end);
        $csvResult = $this->adjustForSettingList($pdfResult);
        $newFileName = pathinfo($fileName, PATHINFO_FILENAME) . '_converted.csv';

        $this->saveAsCsv($csvResult, $newFileName);
    }    

    /**
     * Noah 2025-08-17
     * 取得PDF檔案內容並轉換為CSV格式 
     * 
     * @param string $fileName 檔案名稱
     * @param int $start 開始頁碼
     * @param int $end 結束頁碼
     * @return string
     */
    private function transIoPdfToCsv($fileName, $start, $end = 0): string
    {
        $end = $end === 0 ? $start : $end;
        $path = $this->dataPath . $fileName;
        $result = "";
        while($start <= $end){
            $command = "pdftotext -f {$start} -l {$start} -layout \"{$path}\" - | " .
                "csvcut -d',' -K 11 | " .
                "head -n -4 | " .
                "sed 's/  \+/,/g' | " .
                "sed 's/^,//g' | " .
                "csvformat -D','";
            $result .= shell_exec($command);
            $start++;
        }
        return $result;
    }

    /**
     * Noah 2025-08-17
     * 取得PDF檔案內容並轉換為CSV格式 
     * 
     * @param string $fileName 檔案名稱
     * @param int $start 開始頁碼
     * @param int $end 結束頁碼
     * @return string
     */
    private function transSettingPdfToCsv($fileName, $start, $end = 0): string
    {
        $end = $end === 0 ? $start : $end;
        $path = $this->dataPath . $fileName;
        $result = "";
        while($start <= $end){
            $command = "pdftotext -f {$start} -l {$start} -layout \"{$path}\" - | " .
                // "csvcut -d',' -K 11 | " .
                "head -n -4 | " .
                "sed 's/  \+/,/g' | " .
                // "sed 's/^,//g' | " .
                "csvformat -D','";
            $result .= shell_exec($command);
            $start++;
        }
        return $result;
    }

    /**
     * Noah 2025-08-17
     * 針對 io表的內容格式做調整與篩選 
     * 
     * @param string io表中表格內容
     * @return array
     */
    private function adjustForIoList($content): array
    {
        $lines = explode("\n", $content);

        $lineCount = 0;
        $explodedLines = [];
        foreach ($lines as $line) {
            if((strlen($line) === 3 && (str_starts_with($line, "G") || str_starts_with($line, "E"))) || 
                str_starts_with($line, "...")){
                continue;
            }
            $pattern = '/^[a-zA-Z]+$/';
            $row = str_getcsv($line, ','); // 使用逗號作為分隔符
            if(preg_match($pattern, $row[0])){
                continue;
            }
            if (count($row) === 7) {
                array_splice($row, 3, 1); // 移除第四個欄位
            }
            if(count($row) === 1 || count($row) === 2){
                $text = $row[0];
                $explodedLines[$lineCount - 1][2] .= $text;
                continue;
            }
            array_push($explodedLines, $row);
            $lineCount++;
        }
        return $explodedLines;
    }

    /**
     * Noah 2025-08-26
     * 針對 setting表的內容格式做調整與篩選 
     *
     * @param string $fileName 檔案名稱
     * @return array
     */
    private function adjustForSettingList($content): array
    {
        $lines = explode("\n", $content);

        $explodedLines = [];
        foreach($lines as $line){
            $explodedLines[] = str_getcsv($line);
        }
        return $explodedLines;
    }

    /**
     * Noah 2025-08-17
     * 將轉換後的內容存為 .csv檔案 
     * 
     * @param array $contentArray 已經篩選過 io表內容
     * @param string $newFileName 新檔案名稱
     * @return void
     */
    private function saveAsCsv($contentArray, $newFileName): void
    {
        // 產生新的CSV檔名
        $csvPath = $this->filePath . $newFileName;

        // 開啟CSV檔案準備寫入
        $csvFile = fopen($csvPath, 'w');
        
        // 寫入UTF-8 BOM，確保Excel能正確顯示中文
        fwrite($csvFile, "\xEF\xBB\xBF");

        // 寫入每一行資料
        foreach ($contentArray as $line) {
            fputcsv($csvFile, $line);
        }

        // 關閉檔案
        fclose($csvFile);
    }

    /**
     * Noah 2025-08-17
     * 移除字串中的 UTF-8 BOM
     * 
     * @param string $string 要處理的字串
     * @return string 處理後的字串
     */
    private function removeBOM($string): string
    {
        // 檢查字串是否以 UTF-8 BOM 開頭，並移除
        if (str_starts_with($string, "\xEF\xBB\xBF")) {
            $string = trim(substr($string, 3));
        }
        return $string;
    }
}