<?php

namespace App\DTOs\ErrorList;

use App\DTOs\Common\SelectOptionResponse;
use JsonSerializable;

class ErrorCodeIndexResponse implements JsonSerializable
{
    public array $groups;
    public array $errors;
    public int $errorCount;

    public function __construct(
        array $groups,
        array $errors
    ) {
        $this->groups = $groups;
        $this->errors = $errors;
        $this->errorCount = count($errors);
    }

    public function jsonSerialize(): mixed
    {
        return [
            'groups' => $this->groups,
            'errors' => $this->errors,
            'errorCount' => $this->errorCount
        ];
    }

    /**
     * Noah 2025-12-20
     * - 建立故障碼列表首頁中的資料物件
     * - 透過其他 DTO的 fromArray方法建立子物件
     * @param array $groups
     * @param array $errors
     * @return self
     */
    public static function fromArray(array $groups, array $errors): self
    {
        $groups = SelectOptionResponse::selectOptionsWithGroup($groups, 'groupName', 'parentId');
        $errors = ErrorCodeResponse::fromArray($errors);

        return new self($groups, $errors);
    }
}