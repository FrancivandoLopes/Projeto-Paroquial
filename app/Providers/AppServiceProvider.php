<?php

namespace App\Providers;

use App\Models\Community;
use App\Models\ContactMessage;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Datas em português (ex.: "sábado, 14 de novembro")
        Carbon::setLocale(config('app.locale'));

        // Dados compartilhados com o layout público: rodapé e faixa de aviso urgente.
        View::composer('layouts.public', function ($view) {
            $view->with([
                'navCommunities' => Community::active()->ordered()->get(['id', 'name', 'slug']),
                'urgentPost' => Post::visible()
                    ->where('category', 'urgente')
                    ->where('publish_at', '>=', now()->subDays(7))
                    ->latest('publish_at')
                    ->first(),
            ]);
        });

        // Contador de mensagens não lidas no menu do painel (somente administrador geral).
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', auth()->user()?->isGeneralAdmin()
                ? ContactMessage::whereNull('read_at')->count()
                : 0);
        });
    }
}
