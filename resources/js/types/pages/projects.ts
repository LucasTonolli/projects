import type {
    ActiveProjectSummary,
    NoteType,
    ProjectHealth,
    ProjectStatus,
    Tag,
} from '@/types/hub';

/** Header of the project page (title, badges, Objetivo, Critério de pronto). */
export type ProjectDetail = {
    id: number;
    title: string;
    status: ProjectStatus;
    /** Only for active projects; null otherwise. */
    health: ProjectHealth | null;
    goal: string;
    doneCriteria: string;
    clientName: string | null;
    /** YYYY-MM-DD. */
    targetDate: string | null;
    /** ISO 8601. */
    startedAt: string;
    /** ISO 8601; set for completed/abandoned projects. */
    endedAt: string | null;
    /** Time to finish (ended_at − started_at), in days; null while not ended. */
    durationInDays: number | null;
    /** "O que você aprendeu?"; set for completed/abandoned projects. */
    learning: string | null;
    /** Set while paused. */
    pauseReason: string | null;
};

export type ProjectTask = {
    id: number;
    title: string;
    /** ISO 8601; null for open tasks. */
    doneAt: string | null;
};

export type ProjectNote = {
    id: number;
    title: string;
    type: NoteType;
    tags: Tag[];
    /** Raw Markdown, for "Editar Markdown". */
    content: string;
    /** Rendered and sanitized by the backend (raw HTML stripped): safe for v-html. */
    contentHtml: string;
    /** ISO 8601. */
    updatedAt: string;
};

/** A history event ("Histórico" tab). */
export type ProjectActivity = {
    id: number;
    /** App\Enums\ActivityType value. */
    type: string;
    /** pt-BR label of the type (e.g. "Tarefa concluída"). */
    label: string;
    description: string | null;
    /** ISO 8601. */
    createdAt: string;
};

/** Props of pages/Projects/Show.vue (Inertia::render('Projects/Show')). */
export type ProjectsShowProps = {
    project: ProjectDetail;
    /** Open tasks by position: [0] is the "Próximo passo". Reorder via projects.tasks.order. */
    openTasks: ProjectTask[];
    /** Done tasks, most recently done first ("Ver N tarefas concluídas"). */
    doneTasks: ProjectTask[];
    /** "3 de 8 tarefas". */
    progress: { done: number; total: number };
    /** Most recently updated first. */
    notes: ProjectNote[];
    /** Newest first. */
    history: ProjectActivity[];
    /** Every tag: options of the note form. */
    tags: Tag[];
    /** Another active project, if any: resuming this one swaps places with it. */
    activeProject: ActiveProjectSummary | null;
};

/** An item of the project list (pages/Projects/Index.vue). */
export type ProjectListItem = {
    id: number;
    title: string;
    status: ProjectStatus;
    /** Only for the active project; null otherwise. */
    health: ProjectHealth | null;
    goal: string;
    clientName: string | null;
    /** "Próximo passo"; null when every task is done or the project has ended. */
    nextTask: { id: number; title: string } | null;
    /** "3 de 8 tarefas". */
    progress: { done: number; total: number };
    /** YYYY-MM-DD. */
    targetDate: string | null;
    /** ISO 8601. */
    startedAt: string;
    /** ISO 8601; set for completed/abandoned projects. */
    endedAt: string | null;
    /** ISO 8601 of the latest history event ("última atividade"). */
    lastActivityAt: string | null;
};

/** Current filters of the project list (query string `?status=&search=`). */
export type ProjectsFilters = {
    /** null is "Todos". */
    status: ProjectStatus | null;
    /** Matches the title or the client. */
    search: string | null;
};

/** Props of pages/Projects/Index.vue (Inertia::render('Projects/Index')). */
export type ProjectsIndexProps = {
    /** Matching `filters`: the active one first, then paused, then ended; most recent activity first in each group. */
    projects: ProjectListItem[];
    filters: ProjectsFilters;
    /** Totals per status, ignoring the filters (tabs and empty states). */
    counts: Record<'all' | ProjectStatus, number>;
};
