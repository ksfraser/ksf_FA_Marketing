<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Contracts;

/**
 * EmailTemplateServiceInterface — contract for email template CRUD.
 *
 * @BABOK Related: FR-MKT-001-003
 * @since 1.0.0
 */
interface EmailTemplateServiceInterface
{
    /**
     * Create an email template and return its DTO.
     *
     * @param array $data
     * @return \ksfraser\Marketing\Dto\EmailTemplateDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function createEmailTemplate(array $data): \ksfraser\Marketing\Dto\EmailTemplateDto;

    /**
     * Find an email template by id.
     *
     * @param int $id
     * @return \ksfraser\Marketing\Dto\EmailTemplateDto|null
     */
    public function findEmailTemplateById(int $id): ?\ksfraser\Marketing\Dto\EmailTemplateDto;

    /**
     * Search email templates.
     *
     * @param array $criteria
     * @return \ksfraser\Marketing\Dto\EmailTemplateDto[]
     */
    public function searchEmailTemplates(array $criteria): array;

    /**
     * Update an email template.
     *
     * @param int $id
     * @param array $data
     * @return \ksfraser\Marketing\Dto\EmailTemplateDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function updateEmailTemplate(int $id, array $data): \ksfraser\Marketing\Dto\EmailTemplateDto;

    /**
     * Delete an email template.
     *
     * @param int $id
     * @return void
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function deleteEmailTemplate(int $id): void;
}
