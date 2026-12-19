# Meu Hub — Domínio

Especificação completa: `docs/projects.md`. Leia antes de criar migrations, models ou transições de estado.

O Hub separa **ideias** (captura rápida) de **projetos** (algo decidido para executar). O estado é sempre uma decisão do usuário; a saúde do projeto é calculada, nunca armazenada.

## Entidades

| Entidade | Model sugerido | Campos                                                                                                                                                                             |
| -------- | -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Ideia    | `Idea`         | title (único obrigatório) · summary? · excitement 1–3? · status · discard_reason? · stored_at? (início dos 90 dias) · project_id? (projeto gerado)                                  |
| Projeto  | `Project`      | title · idea_id? · goal (obrigatório) · done_criteria · client_name? (só texto) · priority (tier 1–3) · target_date? · status · started_at · ended_at? · learning? · pause_reason? |
| Tarefa   | `Task`         | project_id · title · position · done · done_at?                                                                                                                                    |
| Nota     | `Note`         | polimórfica (projeto ou ideia) · title · content (markdown) · type · updated_at                                                                                                    |
| Tag      | `Tag`          | name · color (nome de token) · is_fixed. N:N polimórfico com ideias, projetos e notas                                                                                              |
| Evento   | `Activity`     | polimórfico (projeto ou ideia; eventos de tarefa e nota ficam no projeto) · type · description? · created_at                                                                       |

- Não use o nome `Event` para o model: ele conflita com eventos do Laravel.
- Estados são PHP enums:
    - `IdeaStatus`: `inbox`, `stored`, `discarded`, `promoted`
    - `ProjectStatus`: `active`, `paused`, `completed`, `abandoned`
    - `NoteType`: `decision`, `spec`, `reference`, `journal`
- Tags fixas (seed): SaaS, cliente, pessoal, estudo, conteúdo.

## Relações

- Uma ideia gera no máximo um projeto.
- Um projeto tem muitas tarefas (lista ordenada simples, sem fases) e muitas notas.
- "Próximo passo" = primeira tarefa não feita, por `position`.
- "Última atividade" = `Activity` mais recente do projeto.

## Saúde do projeto ativo (calculada)

Ordem de avaliação:

1. `atrasado`: `target_date` no passado.
2. `sem próximo passo`: nenhuma tarefa aberta.
3. `esfriando`: mais de 14 dias sem `Activity`.
4. `em dia`: caso contrário.
