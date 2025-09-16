<?php

namespace Base\Module\Service\UserFields\Enumeration;


interface UserFieldEnumService
{
    public const SERVICE_CODE = 'base.module.userfield.enumeration.service';
    public function getEnumEntity(string $entityObjectId, string $fieldName): ?object;
}