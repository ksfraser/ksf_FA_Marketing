<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Marketing\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\Marketing\Service\CampaignService;

/**
 * CampaignsTabController — controller SRP for the Campaigns tab.
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */
class CampaignsTabController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new CampaignService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'campaign',
            'table'       => '0_ksf_mkt_campaigns',
            'label'       => 'Campaign',
            'labelPlural' => 'Campaigns',
            'hookPrefix'  => 'campaign',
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
        return array_slice($this->service->searchCampaigns([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchCampaigns([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findCampaignById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createCampaign($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateCampaign((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteCampaign((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
