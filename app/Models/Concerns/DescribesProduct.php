<?php

namespace App\Models\Concerns;

/**
 * Inquiries and sample requests outlive the product they were about. Name the product
 * even after it was deleted, so the history never shows a blank cell.
 */
trait DescribesProduct
{
    public function productIsDeleted(): bool
    {
        return $this->product_id !== null && ($this->product === null || $this->product->trashed());
    }

    public function productLabel(): string
    {
        if ($this->product_id === null) {
            return $this->general_label ?? 'General quote request';
        }

        return $this->product?->name ?: 'Deleted item';
    }
}
