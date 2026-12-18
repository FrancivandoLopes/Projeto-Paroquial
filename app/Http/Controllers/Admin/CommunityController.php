<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublication;
use App\Http\Controllers\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

/**
 * Cadastro de comunidades. Rotas protegidas pelo middleware admin.geral.
 */
class CommunityController extends Controller
{
    use HandlesPublication, StoresImages;

    public function index(): View
    {
        return view('admin.communities.index', [
            'communities' => Community::withCount('admins')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.communities.form', [
            'community' => new Community(['active' => true, 'sort_order' => (int) Community::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        Community::create([
            ...Arr::except($data, ['image']),
            'slug' => $this->uniqueSlug(Community::class, $data['name']),
            'image' => $this->storeImage($request, 'image', 'communities'),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_matriz' => $request->boolean('is_matriz'),
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('admin.communities.index')->with('status', 'Comunidade cadastrada.');
    }

    public function edit(Community $community): View
    {
        return view('admin.communities.form', ['community' => $community]);
    }

    public function update(Request $request, Community $community): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $community->update([
            ...Arr::except($data, ['image']),
            'image' => $this->storeImage($request, 'image', 'communities', $community->image),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_matriz' => $request->boolean('is_matriz'),
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('admin.communities.index')->with('status', 'Comunidade atualizada.');
    }

    public function destroy(Community $community): RedirectResponse
    {
        $this->deleteImage($community->image);
        $community->delete();

        return redirect()->route('admin.communities.index')->with('status', 'Comunidade excluída.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'history' => ['nullable', 'string', 'max:20000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
            'is_matriz' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ];
    }
}
