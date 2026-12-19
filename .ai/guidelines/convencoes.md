# Meu Hub — Convenções do projeto

Stack: Laravel + Inertia + Vue 3 (Composition API, `<script setup lang="ts">`) + Tailwind + shadcn-vue, a partir do Vue starter kit oficial. As guidelines do Boost para Laravel, Inertia e Vue continuam valendo; aqui ficam só as escolhas deste projeto.

## Idioma

- Código (classes, métodos, colunas, rotas, props) em inglês.
- Texto da interface, mensagens de validação e notas em português (pt-BR).

## Backend

- Controllers finos: validam com Form Request, chamam uma Action e retornam `Inertia::render` ou redirect.
- Toda mudança de estado passa por uma Action em `app/Actions/` (ver `hub-regras`). Controllers nunca alteram `status` diretamente.
- Enums PHP em `app/Enums/`. Casts nos models.
- Regras calculadas (saúde, próximo passo, progresso, duração) ficam no backend, em accessors ou numa classe dedicada, e chegam ao Vue como props prontas. O front não recalcula regra de negócio.
- Use API Resources ou arrays explícitos para props; não envie models inteiros.
- App de um único usuário: manter o login do starter kit; desabilitar registro público no `config/fortify.php` (e remover as referências de rota no front, senão a build falha).

## Frontend

- Páginas em `resources/js/pages/`, uma pasta por tela: `Dashboard/`, `Ideas/`, `Projects/`, `Review/`, `Archive/`.
- Componentes do domínio em `resources/js/components/hub/` (ex.: `IdeaCard.vue`, `HealthBadge.vue`, `PromoteIdeaDialog.vue`).
- Componentes shadcn-vue ficam em `resources/js/components/ui/`. Adicione com `npx shadcn-vue@latest add <componente>`; não reescreva à mão nem edite a lógica deles. Customize via props, classes e composição.
- Prefira componentes shadcn-vue existentes antes de criar do zero: `Dialog` (promover, descartar, pausar, encerrar), `Card`, `Badge` (saúde, tags), `Tabs` (Tarefas/Notas/Histórico), `Checkbox` (tarefas), `Command` (captura rápida), `Sonner`/toast para feedback.
- Rotas no front sempre via Wayfinder (funções geradas), nunca URLs em string.
- Formulários com o `useForm`/`<Form>` do Inertia; mostrar erros de validação do backend.
- Tipos das props em `resources/js/types/`.
- Captura rápida: atalho de teclado dentro do app (ex.: `Ctrl/Cmd + K`) em um composable `useQuickCapture`, disponível em todas as páginas pelo layout. Título + Enter salva sem sair da página.
- Seguir o layout de `design/` (ver `hub-telas`); cores e espaçamentos via tokens do Tailwind/shadcn, sem valores soltos.

## Testes

- Pest. Toda Action de transição tem teste feliz e testes das regras que bloqueiam (campo obrigatório faltando, limite de ativos).
- Feature tests para as rotas principais de cada tela.
- Rodar `php artisan test` e `npm run build` antes de considerar uma tarefa pronta.

## Git (Orca)

- Um worktree por tarefa/tela, partindo da `main`.
- Commits pequenos, mensagem em português no imperativo ("Adiciona promoção de ideia").
