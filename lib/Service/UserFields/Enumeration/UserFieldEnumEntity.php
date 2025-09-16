<?php

namespace Base\Module\Service\UserFields\Enumeration;


interface UserFieldEnumEntity
{
    public function getValuesParams(): array;
    public function getIdByValue(string $value): int;
    public function setSortBySort(): self;
    public function addNewValue(string $value, ?string $xmlId = null): int;
}