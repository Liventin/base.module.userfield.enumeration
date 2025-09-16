<?php

namespace Base\Module\Src\UserFields\Enumeration;


use CUserFieldEnum;
use Base\Module\Exception\ModuleException;
use Base\Module\Service\UserFields\Enumeration\UserFieldEnumEntity as IUserFieldEnumEntity;

class UserFieldEnumEntity implements IUserFieldEnumEntity
{
    private ?CUserFieldEnum $enumManager = null;
    private ?array $valuesParams = null;
    private string $sort = 'SORT';

    public function __construct(readonly int $fieldId)
    {
    }

    private function prepareEnumManager(): void
    {
        if ($this->enumManager !== null) {
            return;
        }

        $this->enumManager = new CUserFieldEnum();
    }

    private function prepareValuesParams(): void
    {
        if ($this->valuesParams !== null) {
            return;
        }

        $this->prepareEnumManager();
        $dbRes = $this->enumManager::GetList([], ['USER_FIELD_ID' => $this->fieldId]);

        $this->valuesParams = [];
        while ($value = $dbRes->Fetch()) {
            unset($value['USER_FIELD_ID']);
            $this->valuesParams[$value['ID']] = $value;
        }
    }

    /**
     * @return array{index: array{ID: string, VALUE: string, DEF: string, SORT: string, XML_ID: string}}
     */
    public function getValuesParams(): array
    {
        $this->prepareValuesParams();
        return $this->valuesParams;
    }

    public function getIdByValue(string $value): int
    {
        $ufs = $this->getValuesParams();

        $id = 0;
        foreach ($ufs as $uf) {
            if (mb_strtolower(trim($uf['VALUE'])) === mb_strtolower(trim($value))) {
                $id = $uf['ID'];
                break;
            }
        }

        return $id;
    }

    public function setSortByValue(): self
    {
        if ($this->sort === 'VALUE') {
            return $this;
        }
        $this->sort = 'VALUE';
        $this->sortValues();
        return $this;
    }

    public function setSortBySort(): self
    {
        if ($this->sort === 'SORT') {
            return $this;
        }
        $this->sort = 'SORT';
        $this->sortValues();
        return $this;
    }

    private function sortValues(): void
    {
        $this->prepareValuesParams();

        if (empty($this->valuesParams)) {
            return;
        }

        $tempArray = $this->valuesParams;
        $this->valuesParams = null;

        usort($tempArray, function ($a, $b) {
            if ($a[$this->sort] !== $b[$this->sort]) {
                return $a[$this->sort] <=> $b[$this->sort];
            }
            return 0;
        });

        foreach ($tempArray as $value) {
            $this->valuesParams[$value['ID']] = $value;
        }
    }

    /**
     * @param string $value
     * @param string|null $xmlId
     * @return int
     * @throws ModuleException
     */
    public function addNewValue(string $value, ?string $xmlId = null): int
    {
        $this->prepareValuesParams();

        $id = $this->getIdByValue($value);
        if ($id > 0) {
            return $id;
        }

        $field = [
            'ID' => 'n0',
            'VALUE' => $value,
        ];

        if ($xmlId !== null) {
            $field['XML_ID'] = $xmlId;
        }

        $this->valuesParams['n0'] = $field;
        $this->sortValues();

        $sort = 10;
        foreach ($this->valuesParams as &$param) {
            $param['SORT'] = $sort;
            $sort+=10;
        }
        unset($param);

        $this->prepareEnumManager();
        $result = $this->enumManager->SetEnumValues($this->fieldId, $this->valuesParams);

        if (!$result) {
            throw new ModuleException('cant add new value in list');
        }

        $this->valuesParams = null;
        $this->prepareValuesParams();

        return $this->getIdByValue($value);
    }
}
