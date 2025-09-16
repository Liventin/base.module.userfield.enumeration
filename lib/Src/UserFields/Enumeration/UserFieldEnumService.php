<?php

/** @noinspection PhpUnused */

namespace Base\Module\Src\UserFields\Enumeration;


use Bitrix\Main\ORM\Query\Query;
use Bitrix\Main\UserFieldTable;
use Exception;
use Base\Module\Exception\ModuleException;
use Base\Module\Service\UserFields\Enumeration\UserFieldEnumService as IUserFieldEnumService;
use Base\Module\Service\LazyService;

#[LazyService(serviceCode: IUserFieldEnumService::SERVICE_CODE, constructorParams: [])]
class UserFieldEnumService implements IUserFieldEnumService
{
    private array $entities = [];

    /**
     * @param string $entityObjectId
     * @param string $fieldName
     * @return object | null
     * @throws ModuleException
     */
    public function getEnumEntity(string $entityObjectId, string $fieldName): ?object
    {
        $this->prepareFieldEntities($entityObjectId);

        $field = &$this->entities[$entityObjectId][$fieldName];
        if ($field === null) {
            return null;
        }

        if ($field['OBJ'] === null) {
            $field['OBJ'] = new UserFieldEnumEntity($field['ID']);
        }

        return $field['OBJ'];
    }

    /**
     * @param string $entityObjectId
     * @return void
     * @throws ModuleException
     */
    private function prepareFieldEntities(string $entityObjectId): void
    {
        if ($this->entities[$entityObjectId] !== null) {
            return;
        }

        try {
            /** @var Query $query */
            $query = UserFieldTable::query();
            $ufs = $query
                ->addSelect('ID')
                ->addSelect('FIELD_NAME')
                ->where('ENTITY_ID', $entityObjectId)
                ->where('USER_TYPE_ID', 'enumeration')
                ->setCacheTtl(86400)
                ->fetchAll();

            foreach ($ufs as $uf) {
                $this->entities[$entityObjectId][$uf['FIELD_NAME']] = [
                    'ID' => $uf['ID'],
                ];
            }
        } catch (Exception $e){
            throw new ModuleException($e->getMessage());
        }
    }
}
