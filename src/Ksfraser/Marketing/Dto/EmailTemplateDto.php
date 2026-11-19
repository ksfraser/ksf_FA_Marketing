<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Dto;

/**
 * Data transfer object for a marketing email template.
 *
 * @BABOK Related: FR-MKT-001-003
 * @since 1.0.0
 */
class EmailTemplateDto implements \JsonSerializable
{
    public $id;
    public $name;
    public $subject;
    public $body_html;
    public $body_text;
    public $from_name;
    public $from_email;
    public $is_active;
    public $created_by;
    public $created_at;
    public $updated_at;

    /**
     * @param array $data {
     *     @var int|null id
     *     @var string name
     *     @var string subject
     *     @var string|null body_html
     *     @var string|null body_text
     *     @var string|null from_name
     *     @var string|null from_email
     *     @var int is_active
     *     @var int|null created_by
     *     @var string|null created_at
     *     @var string|null updated_at
     * }
     */
    public function __construct(array $data = [])
    {
        $this->id         = $data['id'] ?? null;
        $this->name       = $data['name'] ?? '';
        $this->subject    = $data['subject'] ?? '';
        $this->body_html  = $data['body_html'] ?? null;
        $this->body_text  = $data['body_text'] ?? null;
        $this->from_name  = $data['from_name'] ?? null;
        $this->from_email = $data['from_email'] ?? null;
        $this->is_active  = $data['is_active'] ?? 1;
        $this->created_by = $data['created_by'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public function jsonSerialize(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'subject'    => $this->subject,
            'body_html'  => $this->body_html,
            'body_text'  => $this->body_text,
            'from_name'  => $this->from_name,
            'from_email' => $this->from_email,
            'is_active'  => $this->is_active,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public function toArray(): array
    {
        return $this->jsonSerialize();
    }
}
