<?php
namespace Core;

final class Paginator
{
    public int $page;
    public int $pages;
    public int $offset;

    public function __construct(public int $total, int $page, public int $perPage = 10)
    {
        $this->pages = max(1, (int)ceil($total / $perPage));
        $this->page = min(max(1, $page), $this->pages);
        $this->offset = ($this->page - 1) * $perPage;
    }

    public function links(): array
    {
        $out = [];
        $last = 0;
        for ($i = 1; $i <= $this->pages; $i++) {
            if ($i === 1 || $i === $this->pages || abs($i - $this->page) <= 2) {
                if ($last && $i - $last > 1) $out[] = null;
                $out[] = $i;
                $last = $i;
            }
        }
        return $out;
    }

    public function from(): int
    {
        return $this->total ? $this->offset + 1 : 0;
    }

    public function to(): int
    {
        return min($this->total, $this->offset + $this->perPage);
    }
}
