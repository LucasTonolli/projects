/** Outcome of an archived project; also the value of the `?outcome=` tab filter. */
export type ArchiveOutcome = 'completed' | 'abandoned';

/** A card of the "Arquivo". */
export type ArchivedProject = {
    id: number;
    title: string;
    status: ArchiveOutcome;
    /** "18 dias": ended_at − started_at. */
    durationInDays: number;
    /** ISO 8601. */
    startedAt: string;
    /** ISO 8601 ("26 nov"). */
    endedAt: string;
    /** "Aprendizado". */
    learning: string;
};

/** Props of pages/Archive/Index.vue (Inertia::render('Archive/Index')). */
export type ArchiveIndexProps = {
    /** Projects matching `filter`, most recently ended first. */
    projects: ArchivedProject[];
    /** Current tab: null is "Todos". */
    filter: ArchiveOutcome | null;
    /** Totals per tab, ignoring the filter (tells an empty archive from an empty tab). */
    counts: { all: number; completed: number; abandoned: number };
};
