<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Marketing\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\Marketing\Service\EmailTemplateService;

/**
 * EmailTemplatesTabController — controller SRP for the Email Templates tab.
 *
 * @package ksf_FA_Marketing
 * @since   1.0.0
 */
class EmailTemplatesTabController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new EmailTemplateService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'email_template',
            'table'       => '0_ksf_mkt_email_templates',
            'label'       => 'Email Template',
            'labelPlural' => 'Email Templates',
            'hookPrefix'  => 'email_template',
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
        return array_slice($this->service->searchEmailTemplates([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchEmailTemplates([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findEmailTemplateById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createEmailTemplate($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateEmailTemplate((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteEmailTemplate((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
