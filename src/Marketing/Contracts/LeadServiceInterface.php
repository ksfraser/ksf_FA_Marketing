<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Contracts;

/**
 * LeadServiceInterface — contract for lead CRUD and scoring.
 *
 * @BABOK Related: FR-MKT-001-002
 * @since 1.0.0
 */
interface LeadServiceInterface
{
    /**
     * Create a lead and return its DTO.
     *
     * @param array $data
     * @return \ksfraser\Marketing\Dto\LeadDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function createLead(array $data): \ksfraser\Marketing\Dto\LeadDto;

    /**
     * Find a lead by id.
     *
     * @param int $id
     * @return \ksfraser\Marketing\Dto\LeadDto|null
     */
    public function findLeadById(int $id): ?\ksfraser\Marketing\Dto\LeadDto;

    /**
     * Find a lead by email.
     *
     * @param string $email
     * @return \ksfraser\Marketing\Dto\LeadDto|null
     */
    public function findLeadByEmail(string $email): ?\ksfraser\Marketing\Dto\LeadDto;

    /**
     * Search leads.
     *
     * @param array $criteria
     * @return \ksfraser\Marketing\Dto\LeadDto[]
     */
    public function searchLeads(array $criteria): array;

    /**
     * Update a lead.
     *
     * @param int $id
     * @param array $data
     * @return \ksfraser\Marketing\Dto\LeadDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function updateLead(int $id, array $data): \ksfraser\Marketing\Dto\LeadDto;

    /**
     * Delete a lead.
     *
     * @param int $id
     * @return void
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function deleteLead(int $id): void;

    /**
     * Adjust a lead's score by delta.
     *
     * @param int $id
     * @param int $delta
     * @param string $reason
     * @param string|null $ruleName
     * @return \ksfraser\Marketing\Dto\LeadDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function adjustLeadScore(int $id, int $delta, string $reason, ?string $ruleName = null): \ksfraser\Marketing\Dto\LeadDto;
}
