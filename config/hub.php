<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Projetos ativos
    |--------------------------------------------------------------------------
    |
    | Quantos projetos podem estar ativos ao mesmo tempo. Promover ou retomar
    | um projeto com o limite atingido exige pausar um ativo ou manter o novo
    | como pausado; o limite nunca é excedido silenciosamente.
    |
    */

    'max_active_projects' => (int) env('HUB_MAX_ACTIVE_PROJECTS', 1),

    /*
    |--------------------------------------------------------------------------
    | Saúde do projeto
    |--------------------------------------------------------------------------
    |
    | Dias sem nenhuma atividade para o projeto ativo ser considerado
    | "esfriando".
    |
    */

    'cooling_after_days' => 14,

    /*
    |--------------------------------------------------------------------------
    | Ideias guardadas
    |--------------------------------------------------------------------------
    |
    | Dias que uma ideia pode ficar guardada antes de voltar para a caixa de
    | entrada (comando agendado hub:return-stale-ideas).
    |
    */

    'stale_stored_idea_days' => 90,

];
