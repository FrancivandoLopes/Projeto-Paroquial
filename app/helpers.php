<?php

use App\Models\Setting;
use Carbon\CarbonInterface;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    /**
     * Lê uma configuração do portal (tabela settings), com valor padrão do config/portal.php.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $value = Setting::read($key);

        if (filled($value)) {
            return $value;
        }

        return $default ?? config("portal.settings.$key.default");
    }
}

if (! function_exists('rich')) {
    /**
     * Converte texto simples/Markdown em HTML seguro (tags HTML digitadas são removidas).
     */
    function rich(?string $text): HtmlString
    {
        return new HtmlString(Str::markdown((string) $text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'renderer' => ['soft_break' => "<br>\n"],
        ]));
    }
}

if (! function_exists('format_time')) {
    /**
     * 19:00 => "19h" | 19:30 => "19h30". Aceita "HH:MM[:SS]" ou Carbon.
     */
    function format_time(CarbonInterface|string|null $time): string
    {
        if ($time === null || $time === '') {
            return '';
        }

        $time = $time instanceof CarbonInterface ? $time->format('H:i') : substr($time, 0, 5);
        [$hour, $minute] = array_pad(explode(':', $time), 2, '00');

        return ((int) $hour).'h'.($minute === '00' ? '' : $minute);
    }
}
