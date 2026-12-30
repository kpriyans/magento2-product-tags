<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Api\Data;

interface TagInterface
{
    public const TAG_ID = 'tag_id';
    public const CUSTOMER_ID = 'customer_id';
    public const NAME = 'name';
    public const NORMALIZED_NAME = 'normalized_name';
    public const STATUS = 'status';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    public function getTagId(): ?int;

    public function setTagId(int $tagId): self;

    public function getCustomerId(): ?int;

    public function setCustomerId(int $customerId): self;

    public function getName(): ?string;

    public function setName(string $name): self;

    public function getNormalizedName(): ?string;

    public function setNormalizedName(string $normalizedName): self;

    public function getStatus(): ?string;

    public function setStatus(string $status): self;
}
