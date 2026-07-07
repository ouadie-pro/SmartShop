<?php

declare(strict_types=1);

namespace SmartShop\Helpers;

class Pagination
{
    private int $page;
    private int $perPage;
    private int $offset;

    public function __construct(int $page = 1, int $perPage = 15)
    {
        $this->page = max(1, $page);
        $this->perPage = min(100, max(1, $perPage));
        $this->offset = ($this->page - 1) * $this->perPage;
    }

    public static function fromRequest(int $defaultPerPage = 15): self
    {
        $page = (int) ($_GET['page'] ?? 1);
        $perPage = (int) ($_GET['per_page'] ?? $defaultPerPage);

        return new self($page, $perPage);
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function getOffset(): int
    {
        return $this->offset;
    }

    public function getLimit(): int
    {
        return $this->perPage;
    }

    public function getSqlSuffix(): string
    {
        return "LIMIT {$this->perPage} OFFSET {$this->offset}";
    }
}
