/**
 * Domain types shared by the Hub pages. Values match the PHP enums in app/Enums.
 */

/** App\Enums\ProjectHealth — calculated by the backend, never by the front. */
export type ProjectHealth = 'on_track' | 'no_next_step' | 'cooling' | 'overdue';

/** A tag. `color` is a design token name (e.g. "info", "success"). */
export type Tag = {
    id: number;
    name: string;
    color: string;
};

/** The active project, as shown in the promotion warning ("Já existe um projeto ativo"). */
export type ActiveProjectSummary = {
    id: number;
    title: string;
};

/**
 * App\Enums\PromotionMode — how a promoted idea deals with the active-project limit.
 * - activate: activate the new project (fails if there is already an active one)
 * - create_paused: "Criar como pausado"
 * - pause_current: "Pausar o atual e ativar este"
 */
export type PromotionMode = 'activate' | 'create_paused' | 'pause_current';

/** App\Enums\ProjectStatus — changed only by the backend Actions. */
export type ProjectStatus = 'active' | 'paused' | 'completed' | 'abandoned';

/** App\Enums\NoteType. */
export type NoteType = 'decision' | 'spec' | 'reference' | 'journal';
