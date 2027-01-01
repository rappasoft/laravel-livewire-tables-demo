<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait PersistsDemoOrder
{
    // A drag changes positions only. Never insert a missing row or change a primary key.
    protected function reorder(array $items): void
    {
        $column = self::ORDER_COLUMN;
        $rows = $this->builder();

        DB::transaction(function () use ($rows, $items, $column) {
            foreach ($items as $item) {
                $id = $item['id'] ?? null;
                $position = $item[$column] ?? null;

                if ((! is_int($id) && ! is_string($id)) || ! is_int($position) || $position < 1) {
                    continue;
                }

                (clone $rows)->whereKey($id)->update([$column => $position]);
            }
        });
    }
}
