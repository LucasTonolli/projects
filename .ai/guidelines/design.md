# Meu Hub — Design system "Foco Silencioso"

Fonte da verdade: `design/tokens/escuro.tokens.json` (export do Figma). O tema já está aplicado em `resources/css/app.css`. Referência visual: `design/fundacoes.png`.

## Regra geral

- Use só utilitários do tema. Nada de hex, `bg-[#...]`, `text-[13px]` ou cores da paleta padrão do Tailwind (`bg-zinc-900`, `text-green-400`).
- Tema único escuro. A classe `dark` fica fixa no `<html>`; não implemente alternância de tema.
- Se um token novo for necessário, pare e aponte: ele deve ser criado no Figma primeiro.

## Cores (utilitários)

| Uso                                                | Classe                                                  |
| -------------------------------------------------- | ------------------------------------------------------- |
| Fundo da página                                    | `bg-background`                                         |
| Sidebar                                            | `bg-sidebar`                                            |
| Card / superfície                                  | `bg-card`                                               |
| Superfície elevada (dentro de card, dialog, hover) | `bg-elevated`                                           |
| Item selecionado / ativo na navegação              | `bg-selected`                                           |
| Texto principal                                    | `text-foreground`                                       |
| Texto secundário                                   | `text-secondary-text`                                   |
| Metadados                                          | `text-muted-foreground`                                 |
| Texto sobre botão primário                         | `text-primary-foreground`                               |
| Divisor                                            | `border-border`                                         |
| Borda de input/controle                            | `border-input`                                          |
| Anel de foco                                       | `ring-ring`                                             |
| Botão primário / links de ação                     | `bg-primary` / `text-primary`, hover `bg-primary-hover` |

## Saúde e estados

| Estado                       | Cor                                                | Ícone sugerido (lucide) |
| ---------------------------- | -------------------------------------------------- | ----------------------- |
| Em dia                       | `text-success`                                     | `CircleCheck`           |
| Sem próximo passo            | `text-info`                                        | `ListTodo`              |
| Esfriando                    | `text-warning`                                     | `Snowflake`             |
| Atrasado                     | `text-danger`                                      | `TriangleAlert`         |
| Badge "Concluído"            | `bg-success-surface text-success`                  | —                       |
| Badge "Abandonado" / neutros | `bg-elevated text-secondary-text`                  | —                       |
| Badge "Ativo"                | `bg-selected text-primary`                         | —                       |
| Erro de campo                | `border-danger` + mensagem `text-meta text-danger` | —                       |

Saúde sempre com ícone + texto, nunca só cor. Centralize no componente `HealthBadge.vue`.

## Tipografia (Geist)

| Token           | Classe                            | Uso                                     |
| --------------- | --------------------------------- | --------------------------------------- |
| title 32/40     | `text-title font-semibold`        | Título principal (mobile)               |
| page 24/32      | `text-page font-semibold`         | Título de página (desktop)              |
| section 20/28   | `text-section font-semibold`      | Seções ("Pausados", "Caixa de entrada") |
| component 16/24 | `text-component font-medium`      | Títulos de card e itens                 |
| body 14/20      | `text-body`                       | Texto corrido, inputs, botões           |
| metadata 12/16  | `text-meta text-muted-foreground` | Datas, contadores, labels               |

## Espaçamento, raio e layout

- Espaçamento só na escala 4 · 8 · 12 · 16 · 24 · 32 · 48 → `1 · 2 · 3 · 4 · 6 · 8 · 12` do Tailwind (`p-4`, `gap-6`...). Não use 5, 7, 10 etc.
- Raio: `rounded-sm` (4, small), `rounded-md` (6, chips/badges), `rounded-lg` (8, controles), `rounded-xl` (12, painéis/cards/dialogs).
- Borda de 1 px; elevação por superfície (`bg-card` → `bg-elevated`) + borda, sem sombras fortes.
- Controles com altura 40 px (`h-10`).
- Desktop: sidebar `w-sidebar` (224); conteúdo com `px-8` (32) e `max-w-content` (832) centralizado em telas maiores.
- Mobile: barra inferior fixa; conteúdo com `px-4`.

## Componentes de domínio (`resources/js/components/hub/`)

ProjectCard · IdeaItem · ActionItem (checkbox + próximo passo) · NoteItem · HistoryItem · ReviewStep · HealthBadge · ProgressIndicator · EmptyState. Monte-os com os componentes shadcn-vue de `components/ui/`, aplicando estas classes.
