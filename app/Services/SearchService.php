<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Bill;
use App\Models\Editorial;
use App\Models\HansardEntry;
use App\Models\Motion;
use App\Models\Mp;
use Illuminate\Pagination\LengthAwarePaginator;

final class SearchService
{
    public function globalSearch(string $query, int $perPage = 20): array
    {
        return [
            'mps' => Mp::search($query)->paginate($perPage)->withQueryString(),
            'bills' => Bill::search($query)->paginate($perPage)->withQueryString(),
            'motions' => Motion::search($query)->paginate($perPage)->withQueryString(),
            'hansard' => HansardEntry::search($query)->paginate($perPage)->withQueryString(),
            'editorials' => Editorial::search($query)->paginate($perPage)->withQueryString(),
        ];
    }

    public function searchMps(string $query, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $search = Mp::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $search->where($key, $value);
            }
        }

        return $search->paginate($perPage)->withQueryString();
    }

    public function searchBills(string $query, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $search = Bill::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $search->where($key, $value);
            }
        }

        return $search->paginate($perPage)->withQueryString();
    }

    public function searchMotions(string $query, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $search = Motion::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $search->where($key, $value);
            }
        }

        return $search->paginate($perPage)->withQueryString();
    }

    public function searchHansard(string $query, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $search = HansardEntry::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $search->where($key, $value);
            }
        }

        return $search->paginate($perPage)->withQueryString();
    }

    public function searchEditorials(string $query, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $search = Editorial::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $search->where($key, $value);
            }
        }

        return $search->paginate($perPage)->withQueryString();
    }
}
