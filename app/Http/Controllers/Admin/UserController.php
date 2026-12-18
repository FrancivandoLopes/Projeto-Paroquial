<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Gestão de usuários e permissões. Rotas protegidas pelo middleware admin.geral.
 */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::with('communities')->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => User::ROLE_COMMUNITY, 'active' => true]),
            'communities' => Community::ordered()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request));

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'active' => $request->boolean('active'),
        ]);

        $this->syncCommunities($user, $data);

        return redirect()->route('admin.users.index')->with('status', 'Usuário cadastrado.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user->load('communities'),
            'communities' => Community::ordered()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate($this->rules($request, $user));
        $isSelf = $user->is($request->user());

        $attributes = [
            'name' => $data['name'],
            'email' => $data['email'],
            // Ninguém rebaixa nem desativa a si mesmo (evita ficar sem administrador geral).
            'role' => $isSelf ? $user->role : $data['role'],
            'active' => $isSelf ? true : $request->boolean('active'),
        ];

        if (filled($data['password'] ?? null)) {
            $attributes['password'] = $data['password'];
        }

        $user->update($attributes);
        $this->syncCommunities($user, $data);

        return redirect()->route('admin.users.index')->with('status', 'Usuário atualizado.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Você não pode excluir o próprio usuário.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Usuário excluído.');
    }

    private function rules(Request $request, ?User $user = null): array
    {
        $isCommunityRole = $request->input('role') === User::ROLE_COMMUNITY;

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', Password::min(8)],
            'role' => ['required', Rule::in([User::ROLE_GENERAL, User::ROLE_COMMUNITY])],
            'active' => ['nullable', 'boolean'],
            'communities' => $isCommunityRole ? ['required', 'array', 'min:1'] : ['nullable', 'array'],
            'communities.*' => ['integer', 'exists:communities,id'],
        ];
    }

    /** Administrador de comunidade fica preso às comunidades marcadas; o geral não precisa de vínculo. */
    private function syncCommunities(User $user, array $data): void
    {
        $user->communities()->sync($user->isCommunityAdmin() ? ($data['communities'] ?? []) : []);
    }
}
