/**
 * Domain types shared by the Hub pages. Values match the PHP enums in app/Enums.
 */

/** App\Enums\ProjectHealth — calculated by the backend, never by the front. */
export type ProjectHealth = 'on_track' | 'no_next_step' | 'cooling' | 'overdue';
