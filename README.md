# base.module.userfield.enumeration

<table>
<tr>
<td>
<a href="https://github.com/Liventin/base.module">Bitrix Base Module</a>
</td>
</tr>
</table>

install | update

```
"require": {
    "liventin/base.module.userfield.enumeration": "@stable"
}
```
redirect (optional)
```
"extra": {
  "service-redirect": {
    "liventin/base.module.userfield.enumeration": "module.name",
  }
}
```

```php
<?php

use Base\Module\Service\UserFields\Enumeration\UserFieldEnumService;
use Base\Module\Service\UserFields\Enumeration\UserFieldEnumEntity;

/** @var UserFieldEnumService $enumManager */
$enumManager = Container::get(UserFieldEnumService::SERVICE_CODE);

/** @var UserFieldEnumEntity $enumEntity */
$enumEntity = $enumManager->getEnumEntity(
    'CRM_DEAL',
    'UF_FIELD_ENUM'
);

$enumEntity->getIdByValue('test');

```