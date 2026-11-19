<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Marketing\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\Marketing\Service\LeadService;

/**
 * LeadsTabController — controller SRP for the Leads tab.
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */
class LeadsTabController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new LeadService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'lead',
            'table'       => '0_ksf_mkt_leads',
            'label'       => 'Lead',
            'labelPlural' => 'Leads',
            'hookPrefix'  => 'lead',
            'pk'          => 'id',
            'fields'      => [],
            'fk_ddls'     => [],
            'ddlHooks'    => [],
            'tableSettings' => [],
        ];
    }

    protected function listRows(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        return array_slice($this->service->searchLeads([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchLeads([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findLeadById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createLead($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateLead((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteLead((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
