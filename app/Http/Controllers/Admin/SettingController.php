<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Configurações gerais do portal (textos da paróquia, contatos, banner). Somente administrador geral.
 */
class SettingController extends Controller
{
    use StoresImages;

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'fields' => config('portal.settings'),
            'values' => Setting::map(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = config('portal.settings');

        $rules = [];
        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'textarea' => ['nullable', 'string', 'max:10000'],
                'url' => ['nullable', 'url', 'max:255'],
                'email' => ['nullable', 'email', 'max:255'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $data = $request->validate($rules);
        $current = Setting::map();
        $values = [];

        foreach ($fields as $key => $field) {
            $values[$key] = $field['type'] === 'image'
                ? $this->storeImage($request, $key, 'settings', $current[$key] ?? null)
                : ($data[$key] ?? null);
        }

        Setting::write($values);

        return back()->with('status', 'Configurações salvas.');
    }
}
