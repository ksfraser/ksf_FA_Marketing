<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Contracts;

/**
 * CampaignServiceInterface — contract for campaign CRUD and lifecycle.
 *
 * @BABOK Related: FR-MKT-001-001
 * @since 1.0.0
 */
interface CampaignServiceInterface
{
    /**
     * Create a campaign and return its DTO.
     *
     * @param array $data
     * @return \ksfraser\Marketing\Dto\CampaignDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function createCampaign(array $data): \ksfraser\Marketing\Dto\CampaignDto;

    /**
     * Find a campaign by id.
     *
     * @param int $id
     * @return \ksfraser\Marketing\Dto\CampaignDto|null
     */
    public function findCampaignById(int $id): ?\ksfraser\Marketing\Dto\CampaignDto;

    /**
     * Find a campaign by slug.
     *
     * @param string $slug
     * @return \ksfraser\Marketing\Dto\CampaignDto|null
     */
    public function findCampaignBySlug(string $slug): ?\ksfraser\Marketing\Dto\CampaignDto;

    /**
     * Search campaigns.
     *
     * @param array $criteria
     * @return \ksfraser\Marketing\Dto\CampaignDto[]
     */
    public function searchCampaigns(array $criteria): array;

    /**
     * Update a campaign.
     *
     * @param int $id
     * @param array $data
     * @return \ksfraser\Marketing\Dto\CampaignDto
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function updateCampaign(int $id, array $data): \ksfraser\Marketing\Dto\CampaignDto;

    /**
     * Delete a campaign.
     *
     * @param int $id
     * @return void
     * @throws \ksfraser\Marketing\Exceptions\MarketingException
     */
    public function deleteCampaign(int $id): void;
}
