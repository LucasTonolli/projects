import type { ActiveProjectSummary, ProjectStatus, Tag } from '@/types/hub';

/** An idea in the inbox queue or in "Guardadas". */
export type IdeaListItem = {
    id: number;
    title: string;
    /** "Empolgação N/3"; null when not set. */
    excitement: 1 | 2 | 3 | null;
    tags: Tag[];
    /** ISO 8601; the front formats it ("Hoje"). */
    capturedAt: string;
    /** ISO 8601; null outside "Guardadas". */
    storedAt: string | null;
};

/** Current filters of "Guardadas" (query string `?tag=&excitement=`). */
export type IdeasFilters = {
    tag: number | null;
    excitement: 1 | 2 | 3 | null;
};

/** Props of pages/Ideas/Index.vue (Inertia::render('Ideas/Index')). */
export type IdeasIndexProps = {
    /** The whole inbox, newest first: [0] is the idea in focus, [1] is "Próxima na fila". */
    inbox: IdeaListItem[];
    /** Stored ideas matching `filters`, most recently stored first. */
    stored: IdeaListItem[];
    /** Every stored idea, ignoring filters ("12 ideias"). */
    storedCount: number;
    filters: IdeasFilters;
    /** Tags used by stored ideas: options of the "Todas as tags" filter. */
    tags: Tag[];
    /** Shown in the promotion dialog; null means the new project can simply be activated. */
    activeProject: ActiveProjectSummary | null;
};

/** Props of pages/Ideas/Promote.vue (mobile "Promover a projeto" page). */
export type IdeasPromoteProps = {
    idea: { id: number; title: string };
    activeProject: ActiveProjectSummary | null;
};

/** A discarded or promoted idea ("Descartadas e promovidas"). */
export type DecidedIdea = {
    id: number;
    title: string;
    status: DecidedIdeaStatus;
    excitement: 1 | 2 | 3 | null;
    tags: Tag[];
    /** ISO 8601. */
    capturedAt: string;
    /** ISO 8601 of the discard or promotion; null if that event was not recorded. */
    decidedAt: string | null;
    /** Only for discarded ideas. */
    discardReason: string | null;
    /** The project created from a promoted idea ("Abrir projeto"); null for discarded ideas. */
    project: { id: number; title: string; status: ProjectStatus } | null;
};

/** Status of a decided idea; also the value of the `?status=` filter. */
export type DecidedIdeaStatus = 'discarded' | 'promoted';

/** Props of pages/Ideas/Decided.vue (Inertia::render('Ideas/Decided')). */
export type IdeasDecidedProps = {
    /** Matching `filter`, most recently decided first. */
    ideas: DecidedIdea[];
    /** Current filter: null is "Todas". */
    filter: DecidedIdeaStatus | null;
    /** Totals per filter, ignoring it (tells an empty page from an empty filter). */
    counts: { all: number; discarded: number; promoted: number };
};
