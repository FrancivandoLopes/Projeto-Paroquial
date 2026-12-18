<?php

return [

    /*
    | Administrador geral criado pelo seeder (valores vêm do .env).
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador Geral'),
        'email' => env('ADMIN_EMAIL', 'admin@paroquia.test'),
        'password' => env('ADMIN_PASSWORD', 'trocar-senha-123'),
    ],

    'post_categories' => [
        'comunicado' => 'Comunicado paroquial',
        'aviso' => 'Aviso da comunidade',
        'celebracao' => 'Celebração',
        'campanha' => 'Campanha',
        'acao_social' => 'Ação social',
        'convocacao' => 'Convocação para reunião',
        'urgente' => 'Comunicado urgente',
    ],

    'event_categories' => [
        'celebracao' => 'Celebração',
        'festa' => 'Festa e festividade',
        'formacao' => 'Formação',
        'reuniao' => 'Reunião',
        'retiro' => 'Retiro e encontro',
        'sacramento' => 'Sacramentos',
        'acao_social' => 'Ação social',
        'outro' => 'Outros',
    ],

    'schedule_types' => [
        'missa' => 'Missas e celebrações',
        'reuniao_grupo' => 'Reuniões de grupos',
        'encontro_pastoral' => 'Encontros de pastorais e movimentos',
        'catequese' => 'Catequese',
        'crisma' => 'Crisma',
        'especial' => 'Atividades especiais',
    ],

    'weekdays' => [
        0 => 'Domingo',
        1 => 'Segunda-feira',
        2 => 'Terça-feira',
        3 => 'Quarta-feira',
        4 => 'Quinta-feira',
        5 => 'Sexta-feira',
        6 => 'Sábado',
    ],

    'scopes' => [
        'paroquial' => 'Paroquial (toda a paróquia)',
        'comunitaria' => 'Comunitária',
    ],

    'statuses' => [
        'rascunho' => 'Rascunho',
        'publicado' => 'Publicar agora',
        'agendado' => 'Agendar publicação',
    ],

    /*
    | Campos editáveis em "Configurações do portal" (tabela settings).
    | type: text | textarea | url | email | image
    */
    'settings' => [
        'parish_name' => ['label' => 'Nome da paróquia', 'type' => 'text', 'default' => 'Paróquia Nossa Senhora da Conceição Aparecida'],
        'parish_tagline' => ['label' => 'Frase de apresentação (aparece nos buscadores)', 'type' => 'text', 'default' => 'Portal da Paróquia Nossa Senhora da Conceição Aparecida e de suas comunidades.'],
        'hero_image' => ['label' => 'Imagem do banner principal', 'type' => 'image', 'help' => 'Foto da matriz ou imagem religiosa. Tamanho sugerido: 1600x700 px.'],
        'welcome_title' => ['label' => 'Título de boas-vindas', 'type' => 'text', 'default' => 'Seja bem-vindo à nossa paróquia'],
        'welcome_text' => ['label' => 'Mensagem de boas-vindas', 'type' => 'textarea', 'default' => 'Aqui você acompanha as celebrações, os avisos, os eventos e a vida das comunidades que formam a nossa paróquia. Que Nossa Senhora da Conceição Aparecida nos abençoe e nos guarde.'],
        'about_text' => ['label' => 'Sobre a paróquia (apresentação)', 'type' => 'textarea', 'help' => 'Aceita formatação simples (veja a dica ao lado do campo).'],
        'history_text' => ['label' => 'História da paróquia', 'type' => 'textarea'],
        'mission_text' => ['label' => 'Missão e valores', 'type' => 'textarea'],
        'priest_name' => ['label' => 'Pároco', 'type' => 'text'],
        'address' => ['label' => 'Endereço da secretaria paroquial', 'type' => 'text'],
        'phone' => ['label' => 'Telefone', 'type' => 'text'],
        'whatsapp' => ['label' => 'WhatsApp (somente números, com DDD. Ex.: 86999998888)', 'type' => 'text'],
        'email' => ['label' => 'E-mail de contato', 'type' => 'email'],
        'office_hours' => ['label' => 'Horário de atendimento da secretaria', 'type' => 'textarea'],
        'facebook' => ['label' => 'Facebook (link)', 'type' => 'url'],
        'instagram' => ['label' => 'Instagram (link)', 'type' => 'url'],
        'youtube' => ['label' => 'YouTube (link)', 'type' => 'url'],
    ],
];
