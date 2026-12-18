<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait StoresImages
{
    /**
     * Salva o upload do campo (disco "public") e devolve o caminho a gravar no banco.
     * - Sem arquivo novo: mantém $old (ou remove, se o campo "remove_{campo}" estiver marcado).
     * - Com arquivo novo: apaga a imagem antiga.
     */
    protected function storeImage(Request $request, string $field, string $directory, ?string $old = null): ?string
    {
        if ($request->hasFile($field)) {
            $path = $request->file($field)->store($directory, 'public');
            $this->deleteImage($old);

            return $path;
        }

        if ($old && $request->boolean('remove_'.$field)) {
            $this->deleteImage($old);

            return null;
        }

        return $old;
    }

    protected function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
