import type { ActiveProjectSummary } from '@/types/hub';
import type { DashboardActiveProject } from '@/types/pages/dashboard';
import type { IdeaListItem } from '@/types/pages/ideas';

/**
 * The weekly review in progress (or completed, on the summary).
 *
 * Promoting from the triage: send `return_to: 'review'` with the
 * ideas.promotion.store form to come back to the triage instead of Ideas.
 */
export type Review = {
    id: number;
    /** ISO 8601. */
    startedAt: string;
    /** ISO 8601; null while in progress. */
    completedAt: string | null;
};

/** Props of pages/Review/Triage.vue — step 1 "Triar ideias" (review.triage). */
export type ReviewTriageProps = {
    review: Review;
    /** The oldest inbox idea; null when the inbox is empty. */
    idea: IdeaListItem | null;
    /** "Ideia 2 de 7": position of `idea` (null when the inbox is empty) and total. */
    position: number | null;
    total: number;
    /** "1 revisada · 6 restantes". */
    reviewed: number;
    remaining: number;
    /** Shown in the promotion dialog; null means the new project can simply be activated. */
    activeProject: ActiveProjectSummary | null;
};

/** A paused project to decide on (resume or abandon). */
export type ReviewPausedProject = {
    id: number;
    title: string;
    pauseReason: string | null;
    /** ISO 8601 of the latest history event. */
    lastActivityAt: string | null;
};

/** Props of pages/Review/Project.vue — step 2 "Revisar o projeto" (review.project). */
export type ReviewProjectProps = {
    review: Review;
    /** null when there is no active project. */
    activeProject: DashboardActiveProject | null;
    /** Most recently changed first. */
    pausedProjects: ReviewPausedProject[];
};

/** Props of pages/Review/Summary.vue — step 3 "Revisão concluída" (review.summary). */
export type ReviewSummaryProps = {
    review: Review;
    /** "7 ideias triadas · 4 guardadas · 2 descartadas · 1 promovida". */
    summary: {
        triaged: number;
        stored: number;
        discarded: number;
        promoted: number;
    };
    /** "Projeto ativo · Próximo passo"; null when there is no active project. */
    activeProject: DashboardActiveProject | null;
};
