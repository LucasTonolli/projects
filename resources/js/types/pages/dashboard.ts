import type { ProjectHealth } from '@/types/hub';

/** The active project card ("Projeto ativo"). */
export type DashboardActiveProject = {
    id: number;
    title: string;
    /** Shown under the title. */
    goal: string;
    health: ProjectHealth;
    /** "Próximo passo": first open task by position; null when every task is done. */
    nextTask: { id: number; title: string } | null;
    /** "3 de 8 tarefas concluídas". */
    progress: { done: number; total: number };
};

/** An item of "Pausados". */
export type DashboardPausedProject = {
    id: number;
    title: string;
};

/** Props of pages/Dashboard/Index.vue (Inertia::render('Dashboard/Index')). */
export type DashboardProps = {
    /** null renders the "Nenhum projeto ativo" empty state. */
    activeProject: DashboardActiveProject | null;
    /** Every paused project, most recently changed first. */
    pausedProjects: DashboardPausedProject[];
};
