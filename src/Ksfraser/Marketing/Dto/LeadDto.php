<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Dto;

/**
 * Data transfer object for a marketing lead.
 *
 * Immutable value object carrying lead data. Contains no persistence logic.
 *
 * @BABOK Related: FR-MKT-001-002
 * @since 1.0.0
 */
class LeadDto implements \JsonSerializable
{
    public $id;
    public $email;
    public $first_name;
    public $last_name;
    public $company;
    public $phone;
    public $title;
    public $source;
    public $status;
    public $lead_score;
    public $owner_id;
    public $converted_to_debtor_no;
    public $created_at;
    public $updated_at;

    /**
     * @param array $data {
     *     @var int|null id
     *     @var string email
     *     @var string|null first_name
     *     @var string|null last_name
     *     @var string|null company
     *     @var string|null phone
     *     @var string|null title
     *     @var string source
     *     @var string status
     *     @var int lead_score
     *     @var int|null owner_id
     *     @var int|null converted_to_debtor_no
     *     @var string|null created_at
     *     @var string|null updated_at
     * }
     */
    public function __construct(array $data = [])
    {
        $this->id                   = $data['id'] ?? null;
        $this->email                = $data['email'] ?? '';
        $this->first_name           = $data['first_name'] ?? null;
        $this->last_name            = $data['last_name'] ?? null;
        $this->company              = $data['company'] ?? null;
        $this->phone                = $data['phone'] ?? null;
        $this->title                = $data['title'] ?? null;
        $this->source               = $data['source'] ?? 'manual';
        $this->status               = $data['status'] ?? 'new';
        $this->lead_score           = $data['lead_score'] ?? 0;
        $this->owner_id             = $data['owner_id'] ?? null;
        $this->converted_to_debtor_no = $data['converted_to_debtor_no'] ?? null;
        $this->created_at           = $data['created_at'] ?? null;
        $this->updated_at           = $data['updated_at'] ?? null;
    }

    public function jsonSerialize(): array
    {
        return [
            'id'                   => $this->id,
            'email'                => $this->email,
            'first_name'           => $this->first_name,
            'last_name'            => $this->last_name,
            'company'              => $this->company,
            'phone'                => $this->phone,
            'title'                => $this->title,
            'source'               => $this->source,
            'status'               => $this->status,
            'lead_score'           => $this->lead_score,
            'owner_id'             => $this->owner_id,
            'converted_to_debtor_no' => $this->converted_to_debtor_no,
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }

    public function toArray(): array
    {
        return $this->jsonSerialize();
    }
}
