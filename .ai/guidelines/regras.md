# Meu Hub — Regras de negócio

Estas regras valem em qualquer camada (UI, rota, comando, seed). Implemente cada transição como uma Action própria (ex.: `PromoteIdea`, `PauseProject`), com validação e teste Pest. Nunca altere `status` diretamente fora dessas Actions.

## Criação

- Ideia exige só o título. Nenhum outro campo é obrigatório na criação.
- Exija campos na transição, não na criação.

## Transições de ideia

- `inbox → stored`, `inbox|stored → discarded` (exige `discard_reason`).
- `inbox|stored → promoted`: exige objetivo, critério de pronto e pelo menos 1 tarefa. Cria o projeto, liga `idea.project_id` e `project.idea_id`.
- Ideia `stored` há mais de 90 dias volta para `inbox` (comando agendado).

## Transições de projeto

- `active ⇄ paused`. Pausar exige motivo de uma linha.
- `active → completed`, `active|paused → abandoned`. Ambos exigem `learning` e preenchem `ended_at`.
- Tempo de conclusão = `ended_at − started_at`.

## Um ativo por vez

- No máximo 1 projeto `active` (limite configurável em `config/hub.php`, padrão 1).
- Ao promover ou retomar com o limite atingido: oferecer pausar o ativo atual ou criar/manter o novo como `paused`. Nunca exceder o limite silenciosamente.
- Retomar um pausado com um ativo existente = trocar de lugar (o atual vira `paused`, com motivo).

## Histórico

- Toda ação relevante (criar, mudar estado, marcar tarefa, criar/editar nota) gera uma `Activity`. Use observers ou a própria Action, sem duplicar.

## Nada é apagado

- Sem delete de ideias ou projetos na UI nem nas Actions. Descartados e abandonados vão para o Arquivo.
- Não use `forceDelete`.
