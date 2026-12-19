# Meu Hub — Telas

Tema escuro "Foco Silencioso". Cada tela tem versão desktop (1120 × 688, referência ampla em 1440 × 900) e, quando existir, mobile. Antes de implementar ou alterar uma tela, abra as imagens correspondentes em `design/desktop/` e `design/mobile/` e siga-as. Componentes e tokens: `design/fundacoes.png` (e `hub-design` quando existir).

Em caso de conflito entre layout e regra de negócio, a regra (`hub-regras`) vence; aponte o conflito.

## Estrutura de navegação

- **Desktop:** sidebar fixa de 224 px (Painel, Ideias com contador "N ideias para triar", Revisão semanal, Arquivo; botão "Capturar ideia" no rodapé). Header da página com título e botão "Comandos Ctrl K".
- **Mobile:** barra inferior com Painel, Ideias, Capturar (botão central em destaque), Revisão, Arquivo.

## Telas

| Tela                    | Arquivo                   | Conteúdo                                                                                                                                                                                                                   |
| ----------------------- | ------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Painel                  | `painel.png`              | Card do projeto ativo (objetivo, saúde, próximo passo com "Concluir tarefa", progresso "3 de 8 tarefas", "Abrir projeto"); Pausados abaixo; atalho "N ideias para triar" (mobile)                                          |
| Ideias                  | `ideias.png`              | Caixa de entrada com contador (item em foco com Promover a projeto / Guardar / Descartar, "Próxima na fila"); Guardadas com filtros por tag e empolgação; links "Ver todas" e "Descartadas e promovidas"                   |
| Projeto · Tarefas       | `projeto-tarefas.png`     | Título, badges de estado e saúde, ações Pausar / Encerrar projeto; Objetivo e Critério de pronto; abas; lista ordenável (arrastar) com checkbox, "Próximo passo" marcado, "+ Adicionar tarefa", "Ver N tarefas concluídas" |
| Projeto · Notas         | `projeto-notas.png`       | Notas em Markdown renderizado, data de atualização, tags; botão "Editar Markdown"                                                                                                                                          |
| Projeto · Histórico     | `projeto-historico.png`   | Linha do tempo de eventos (tipo, detalhe, data e hora)                                                                                                                                                                     |
| Arquivo                 | `arquivo.png`             | Filtros Todos / Concluídos / Abandonados; cards com estado, duração, período, aprendizado e "Abrir projeto"                                                                                                                |
| Revisão · Triagem       | `revisao-1-triagem.png`   | Etapa 1 de 3; uma ideia por vez ("Ideia 2 de 7") com Guardar / Promover / Descartar; cada decisão abre a próxima                                                                                                           |
| Revisão · Projeto ativo | `revisao-2-projeto.png`   | Etapa 2 de 3; card do ativo com saúde e próximo passo; "Concluir revisão"                                                                                                                                                  |
| Revisão · Conclusão     | `revisao-3-conclusao.png` | Etapa 3 de 3; resumo (ideias triadas, guardadas, descartadas, promovidas; projeto ativo e próximo passo); "Voltar ao Painel"                                                                                               |
| Captura rápida          | `captura.png`             | Dialog (desktop) ou bottom sheet (mobile) só com Título; Enter salva; Esc fecha; vai para a caixa de entrada                                                                                                               |
| Promover ideia          | `promover.png`            | Dialog (desktop) ou página (mobile): Objetivo*, Critério de pronto*, Primeira tarefa\*, Cliente (opcional). Se já houver ativo: aviso + "Criar como pausado" / "Pausar o atual e ativar este"                              |
| Encerrar projeto        | `encerrar.png`            | Dialog: desfecho Concluído / Abandonado, "O que você aprendeu?"\*, Cancelar / Arquivar projeto                                                                                                                             |

## Estados visuais obrigatórios

- Saúde: Em dia, Sem próximo passo, Esfriando, Atrasado (cores em `fundacoes.png`).
- Vazios: "Nenhum projeto ativo" com link para pausados.
- Botões: padrão, hover, foco, desabilitado, salvando.
- Inputs: padrão, foco, erro com mensagem ("O título é obrigatório.").

Fora do escopo: agenda, hábitos, planejamento semanal, área de estudos.
