<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Dto;

/**
 * Data transfer object for a marketing campaign.
 *
 * Immutable value object carrying campaign data between service, DAO, and
 * controller layers. Contains no persistence logic.
 *
 * @BABOK Related: FR-MKT-001-001
 * @since 1.0.0
 */
class CampaignDto implements \JsonSerializable
{
    /** @var int|null */
    public $id;
    /** @var string */
    public $name;
    /** @var string */
    public $slug;
    /** @var string|null */
    public $description;
    /** @var string */
    public $type;
    /** @var string */
    public $status;
    /** @var string|null */
    public $start_date;
    /** @var string|null */
    public $end_date;
    /** @var float|null */
    public $budget;
    /** @var string */
    public $currency;
    /** @var int|null */
    public $owner_id;
    /** @var int|null */
    public $created_by;
    /** @var string|null */
    public $created_at;
    /** @var string|null */
    public $updated_at;

    /**
     * @param array $data {
     *     @var int|null id
     *     @var string name
     *     @var string slug
     *     @var string|null description
     *     @var string type
     *     @var string status
     *     @var string|null start_date
     *     @var string|null end_date
     *     @var float|null budget
     *     @var string currency
     *     @var int|null owner_id
     *     @var int|null created_by
     *     @var string|null created_at
     *     @var string|null updated_at
     * }
     */
    public function __construct(array $data = [])
    {
        $this->id          = $data['id'] ?? null;
        $this->name        = $data['name'] ?? '';
        $this->slug        = $data['slug'] ?? '';
        $this->description = $data['description'] ?? null;
        $this->type        = $data['type'] ?? 'email';
        $this->status      = $data['status'] ?? 'draft';
        $this->start_date  = $data['start_date'] ?? null;
        $this->end_date    = $data['end_date'] ?? null;
        $this->budget      = $data['budget'] ?? null;
        $this->currency    = $data['currency'] ?? 'USD';
        $this->owner_id    = $data['owner_id'] ?? null;
        $this->created_by  = $data['created_by'] ?? null;
        $this->created_at  = $data['created_at'] ?? null;
        $this->updated_at  = $data['updated_at'] ?? null;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'type'        => $this->type,
            'status'      => $this->status,
            'start_date'  => $this->start_date,
            'end_date'    => $this->end_date,
            'budget'      => $this->budget,
            'currency'    => $this->currency,
            'owner_id'    => $this->owner_id,
            'created_by'  => $this->created_by,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return $this->jsonSerialize();
    }
}
