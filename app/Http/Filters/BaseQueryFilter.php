<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class BaseQueryFilter {
    protected array $functionMapping = [
        'perPage' => 'perPage',
        'offset' => 'offset',
        'orderBy' => 'orderBy'
    ];

    public function __construct(
        protected Builder $query,
        protected int     $maxPerPage = 100,
        protected bool    $applyPerPageAnyways = true,
    ) {}

    public function apply(array $filters): Builder {
        if ($this->applyPerPageAnyways && ! array_key_exists('perPage', $filters)) {
            $filters = array_merge($filters, ['perPage' => $this->maxPerPage]);
        }

        foreach ($filters as $filterName => $filterValue) {
            if (isset($this->functionMapping[$filterName])) {
                $funcName = $this->functionMapping[$filterName];
                $this->$funcName($filterValue);
            }
        }

        return $this->query;
    }

    protected function perPage(int $perPage) {
        $this->query->limit(min($perPage, $this->maxPerPage));
    }

    protected function offset(int $offset) {
        $this->query->offset($offset);
    }

    protected function orderBy(string $orderBy) {
        $this->query->orderBy($orderBy);
    }
}