<?php

namespace App\DTOs\ErrorList;

use JsonSerializable;

class ErrorCodeResponse implements JsonSerializable
{
    public int $id;
    public int $groupId;
    public string $level;
    public string $errorCode;
    public string $errorMessage;
    public ?string $note;
    public string $parentGroup;
    public string $groupName;

    public function __construct(
        int $id,
        int $groupId,
        string $level,
        string $errorCode,
        string $errorMessage,
        ?string $note = null,
        string $parentGroup = '',
        string $groupName = ''
    ) {
        $this->id = $id;
        $this->groupId = $groupId;
        $this->level = $level;
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
        $this->note = $note;
        $this->parentGroup = $parentGroup;
        $this->groupName = $groupName;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'groupId' => $this->groupId,
            'level' => $this->level,
            'errorCode' => $this->errorCode,
            'errorMessage' => $this->errorMessage,
            'note' => $this->note,
            'parentGroup' => $this->parentGroup,
            'groupName' => $this->groupName
        ];
    }

    /**
     * Noah 2025-12-20
     * - 使用資料庫資料建立 ErrorCodeResponse物件陣列
     * @param array $data
     * @return self[]
     */
    public static function fromArray(array $data): array
    {
        return array_map(function ($item) {
            return new self(
                $item['id'],
                $item['group_id'],
                $item['level'],
                $item['error_code'],
                $item['error_message'],
                $item['note'] ?? null,
                $item['parentGroup'] ?? '',
                $item['groupName'] ?? ''
            );
        }, $data);
    }
}