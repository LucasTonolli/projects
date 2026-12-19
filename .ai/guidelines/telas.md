# Meu Hub — Telas

Tema escuro "Foco Silencioso". Cada tela tem versão desktop (1120 × 688, referência ampla em `design/13 · Painel 1440 × 900.png`) e, quando existir, mobile. Todas as imagens ficam soltas em `design/`, com os nomes exatos da tabela abaixo. Antes de implementar ou alterar uma tela, abra as imagens correspondentes e siga-as. Tokens e componentes: `hub-design`.

Em caso de conflito entre layout e regra de negócio, a regra (`hub-regras`) vence; aponte o conflito.

## Estrutura de navegação

- **Desktop:** sidebar fixa de 224 px (Painel, Ideias com contador "N ideias para triar", Revisão semanal, Arquivo; botão "Capturar ideia" no rodapé). Header da página com título e botão "Comandos Ctrl K".
- **Mobile:** barra inferior com Painel, Ideias, Capturar (botão central em destaque), Revisão, Arquivo.

## Telas

| Tela                    | Desktop · Mobile (em `design/`)                                  | Conteúdo                                                                                                                                                                                                                   |
| ----------------------- | ---------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Painel                  | `01 · Painel.png` · `01 · Painel - Mobile.png`                   | Card do projeto ativo (objetivo, saúde, próximo passo com "Concluir tarefa", progresso "3 de 8 tarefas", "Abrir projeto"); Pausados abaixo; atalho "N ideias para triar" (mobile)                                          |
| Ideias                  | `02 · Ideias.png` · `04 · Ideias - Mobile.png`                   | Caixa de entrada com contador (item em foco com Promover a projeto / Guardar / Descartar, "Próxima na fila"); Guardadas com filtros por tag e empolgação; links "Ver todas" e "Descartadas e promovidas"                   |
| Projeto · Tarefas       | `03 · Projeto — Tarefas.png` · `02 · Projeto - Mobile.png`       | Título, badges de estado e saúde, ações Pausar / Encerrar projeto; Objetivo e Critério de pronto; abas; lista ordenável (arrastar) com checkbox, "Próximo passo" marcado, "+ Adicionar tarefa", "Ver N tarefas concluídas" |
| Projeto · Notas         | `04 · Projeto — Notas.png` · —                                   | Notas em Markdown renderizado, data de atualização, tags; botão "Editar Markdown"                                                                                                                                          |
| Projeto · Histórico     | `05 · Projeto — Histórico.png` · —                               | Linha do tempo de eventos (tipo, detalhe, data e hora)                                                                                                                                                                     |
| Arquivo                 | `06 · Arquivo.png` · `07 · Arquivo - Mobile.png`                 | Filtros Todos / Concluídos / Abandonados; cards com estado, duração, período, aprendizado e "Abrir projeto"                                                                                                                |
| Revisão · Triagem       | `07 · Triagem.png` · `05 · Triar ideias - Mobile.png`            | Etapa 1 de 3; uma ideia por vez ("Ideia 2 de 7") com Guardar / Promover / Descartar; cada decisão abre a próxima                                                                                                           |
| Revisão · Projeto ativo | `08 · Revisar projeto.png` · `06 · Revisar projeto - Mobile.png` | Etapa 2 de 3; card do ativo com saúde e próximo passo; "Concluir revisão"                                                                                                                                                  |
| Revisão · Conclusão     | `09 · Revisão concluída.png` · —                                 | Etapa 3 de 3; resumo (ideias triadas, guardadas, descartadas, promovidas; projeto ativo e próximo passo); "Voltar ao Painel"                                                                                               |
| Captura rápida          | `10 · Captura rápida.png` · `03 · Captura rápida - Mobile.png`   | Dialog (desktop) ou bottom sheet (mobile) só com Título; Enter salva; Esc fecha; vai para a caixa de entrada                                                                                                               |
| Promover ideia          | `11 · Promover ideia.png` · `08 · Promover ideia - Mobile.png`   | Dialog (desktop) ou página (mobile): Objetivo*, Critério de pronto*, Primeira tarefa\*, Cliente (opcional). Se já houver ativo: aviso + "Criar como pausado" / "Pausar o atual e ativar este"                              |
| Encerrar projeto        | `12 · Encerrar projeto.png` · —                                  | Dialog: desfecho Concluído / Abandonado, "O que você aprendeu?"\*, Cancelar / Arquivar projeto                                                                                                                             |

## Estados visuais obrigatórios

- Saúde: Em dia, Sem próximo passo, Esfriando, Atrasado (cores em `hub-design`).
- Vazios: "Nenhum projeto ativo" com link para pausados.
- Botões: padrão, hover, foco, desabilitado, salvando.
- Inputs: padrão, foco, erro com mensagem ("O título é obrigatório.").

Fora do escopo: agenda, hábitos, planejamento semanal, área de estudos.
