<?php

namespace App\Models\Concerns;

trait HasImage
{
    /**
     * URL pública da imagem (ou um placeholder). Usa asset() para funcionar em qualquer host/porta.
     */
    public function getImageSrcAttribute(): string
    {
        return $this->image ? asset('storage/'.$this->image) : asset('images/placeholder.svg');
    }

    public function getHasImageAttribute(): bool
    {
        return filled($this->image);
    }
}
