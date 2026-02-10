<?php

namespace App\DTOs\Common;

use JsonSerializable;

class SelectOptionResponse implements JsonSerializable
{
    public int $id;
    public string $name;
    public int|null $group = null;   

    public function __construct(int $id, string $name, int|null $group = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->group = $group;
    }

    /**
     * 實作 JsonSerializable 介面，定義 JSON 序列化行為
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'group' => $this->group,
        ];
    }

    /**
     * Noah 2025-12-10
     * 將一組資料轉換為 SelectOptionResponse 陣列
     * @param array $items 資料陣列
     * @param string|null $groupKey 群組鍵值（可選）
     * @return SelectOptionResponse[] SelectOptionResponse 陣列
     */
    public static function selectOptions(array $items, string | null $groupKey = null): array
    {
        // 使用 array_map 進行高效轉換
        return array_map(
            function ($item) use ($groupKey) {
                $id = $item['id'];
                $name =  $item['name'];
                if(!$groupKey) {
                    return new self($id, $name);
                }
                return new self($id, $name, $item[$groupKey]);
            },
            $items
        );
    }

    public static function selectOptionsWithGroup(array $items, string $optionName, string | null $groupKey = null): array
    {
        $optionsWithGroup = [];
        array_map(
            function ($item) use (&$optionsWithGroup, $optionName, $groupKey) {
                $id = $item['id'];
                $name =  $item[$optionName];
                $group = $item[$groupKey];
                $option = new self($id, $name, $group);
                $optionsWithGroup[$item['parentGroup']][] = $option;
            },
            $items
        );
        return $optionsWithGroup;
    }
}