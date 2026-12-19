# Meu Hub — Entidades e Fluxo

Atualizado em 2026-12-02. Documento vivo: https://claude.ai/artifact/Sg6bATysTkHBjgtEdUwafb

## Contexto

O Hub separa **ideias** de **projetos** e calcula o status a partir do que realmente acontece, para que manter o padrão não dependa de disciplina.

Problemas do Notion atual: ~25 de 31 itens "Não iniciada" (na prática, ideias); "Ativo" e "Status" se contradizem; prioridade preenchida só em 8; o modelo de página (Objetivo, Tarefas, Documentação, Tempo de conclusão) é pesado para uma ideia solta.

### Princípios

1. Capturar em 5 segundos: uma ideia exige só o título.
2. Exigir campos na transição, não na criação.
3. Uma única fonte de status: o estado é uma decisão sua; a saúde é calculada.
4. Um ativo por vez, para manter o foco.
5. Tudo do projeto num lugar: objetivo, tarefas e notas.

## Entidades (6)

| Entidade | Para quê                                              | Campos principais                                                                                                                                                                                                                                  |
| -------- | ----------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Ideia    | Captura rápida                                        | título · resumo (opcional) · tags · empolgação 1–3 (opcional) · estado (caixa de entrada, guardada, descartada, promovida) · motivo do descarte · projeto gerado                                                                                   |
| Projeto  | Algo que você decidiu executar                        | título · ideia de origem · objetivo (obrigatório) · critério de pronto · cliente (opcional, só o nome) · prioridade (Tier 1–3) · prazo-alvo (opcional) · estado (ativo, pausado, concluído, abandonado) · iniciado em · encerrado em · aprendizado |
| Tarefa   | Passos do projeto, lista ordenada simples (sem fases) | projeto · título · feita · ordem · feita em                                                                                                                                                                                                        |
| Nota     | Documentação                                          | projeto (ou ideia) · título · conteúdo markdown · tipo (decisão, especificação, referência, diário) · atualizada em                                                                                                                                |
| Tag      | Agrupar por tema                                      | nome · cor · fixa ou livre (N:N com ideias e projetos). Fixas: SaaS, cliente, pessoal, estudo, conteúdo                                                                                                                                            |
| Evento   | Histórico automático                                  | entidade · tipo · data                                                                                                                                                                                                                             |

Uma ideia gera no máximo um projeto. Um projeto tem várias tarefas e notas. Eventos alimentam "última atividade" e tempo de conclusão. O "próximo passo" é a primeira tarefa aberta.

## Ciclo de vida

- Ideia: Caixa de entrada → Guardada → Descartada (ou descartar direto). Promover (da caixa ou de guardada) exige objetivo, critério de pronto e 1ª tarefa.
- Projeto: Ativo ⇄ Pausado; Ativo → Concluído; Ativo/Pausado → Abandonado.
- Saúde calculada do ativo: em dia, sem próximo passo, esfriando (>14 dias sem evento), atrasado (prazo passou).

## Fluxos

1. Capturar: atalho global, título + Enter.
2. Triar: guardar, descartar (com motivo) ou promover.
3. Promover: pede objetivo, critério de pronto e 1ª tarefa; se já houver um ativo, oferece pausá-lo ou criar o novo já pausado.
4. Executar: marcar tarefas e escrever notas; cada ação gera evento.
5. Pausar (motivo de uma linha) e retomar (troca de lugar com o ativo atual).
6. Encerrar: concluir ou abandonar pede aprendizado; registra duração.
7. Revisão semanal: esvaziar caixa de entrada, checar o ativo, decidir pausados.

## Regras

- 1 projeto ativo por vez (configurável).
- Promoção exige objetivo, critério de pronto e ≥1 tarefa.
- Encerrar exige aprendizado; pausar exige motivo.
- Ideia guardada há >90 dias volta para triagem.
- Nada é apagado: descartados/abandonados vão para o arquivo.
- Tempo de conclusão = encerrado em − iniciado em.

## Telas

- Painel: ativo em destaque (objetivo, próximo passo, saúde, progresso), pausados abaixo, contador da caixa de entrada.
- Ideias: caixa de entrada + guardadas em cartões compactos, filtro por tag/empolgação.
- Projeto: objetivo, critério de pronto, cliente; abas Tarefas, Notas, Histórico.
- Revisão semanal: passo a passo.
- Arquivo: concluídos e abandonados com duração e aprendizado.
- Captura rápida (atalho).

## Fora do escopo do Hub

- Planejamento semanal, hábitos/rotina e eventos de agenda: ficam no Notion ou num app específico.
- Área de estudos/tecnologias: fica no Notion ou num app específico.
