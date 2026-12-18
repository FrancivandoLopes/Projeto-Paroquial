<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublication;
use App\Http\Controllers\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Ministry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MinistryController extends Controller
{
    use HandlesPublication, StoresImages;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ministry::class);
        $user = $request->user();

        $type = $request->query('type');

        $ministries = Ministry::query()
            ->with('communities')
            ->when(! $user->isGeneralAdmin(), fn ($q) => $q->whereHas(
                'communities', fn ($c) => $c->whereIn('communities.id', $user->communityIds())
            ))
            ->when(in_array($type, [Ministry::TYPE_GROUP, Ministry::TYPE_PASTORAL], true), fn ($q) => $q->where('type', $type))
            ->orderBy('type')
            ->ordered()
            ->get();

        return view('admin.ministries.index', ['ministries' => $ministries, 'type' => $type]);
    }

    public function create(): View
    {
        $this->authorize('create', Ministry::class);

        return view('admin.ministries.form', [
            'ministry' => new Ministry(['type' => Ministry::TYPE_GROUP, 'active' => true]),
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Ministry::class);

        $data = $request->validate($this->rules($request, true));

        $ministry = Ministry::create([
            ...Arr::except($data, ['communities', 'image']),
            'slug' => $this->uniqueSlug(Ministry::class, $data['name']),
            'image' => $this->storeImage($request, 'image', 'ministries'),
            'sort_order' => $data['sort_order'] ?? 0,
            'show_contact' => $request->boolean('show_contact'),
            'active' => $request->boolean('active'),
        ]);

        $ministry->communities()->sync($data['communities'] ?? []);

        return redirect()->route('admin.ministries.index')->with('status', 'Cadastro salvo com sucesso.');
    }

    public function edit(Ministry $ministry): View
    {
        $this->authorize('update', $ministry);

        return view('admin.ministries.form', [
            'ministry' => $ministry->load('communities'),
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Ministry $ministry): RedirectResponse
    {
        $this->authorize('update', $ministry);
        $isGeneral = $request->user()->isGeneralAdmin();

        $data = $request->validate($this->rules($request, $isGeneral, $ministry));

        $attributes = [
            ...Arr::except($data, ['communities', 'image']),
            'image' => $this->storeImage($request, 'image', 'ministries', $ministry->image),
            'show_contact' => $request->boolean('show_contact'),
        ];

        if ($isGeneral) {
            // Somente o administrador geral altera nome, tipo, situação e comunidades de atuação.
            $attributes['active'] = $request->boolean('active');
            $attributes['sort_order'] = $data['sort_order'] ?? 0;
        }

        $ministry->update($attributes);

        if ($isGeneral) {
            $ministry->communities()->sync($data['communities'] ?? []);
        }

        return redirect()->route('admin.ministries.index')->with('status', 'Informações atualizadas.');
    }

    public function destroy(Ministry $ministry): RedirectResponse
    {
        $this->authorize('delete', $ministry);

        $this->deleteImage($ministry->image);
        $ministry->delete();

        return redirect()->route('admin.ministries.index')->with('status', 'Cadastro excluído.');
    }

    /** Administrador de comunidade só recebe regras dos campos de conteúdo. */
    private function rules(Request $request, bool $structural, ?Ministry $ministry = null): array
    {
        $content = [
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'purpose' => ['nullable', 'string', 'max:10000'],
            'how_to_join' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'show_contact' => ['nullable', 'boolean'],
        ];

        if (! $structural) {
            return $content;
        }

        return [
            ...$content,
            'type' => ['required', Rule::in([Ministry::TYPE_GROUP, Ministry::TYPE_PASTORAL])],
            'name' => ['required', 'string', 'max:160'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
            'active' => ['nullable', 'boolean'],
            'communities' => ['nullable', 'array'],
            'communities.*' => ['integer', 'exists:communities,id'],
        ];
    }
}
