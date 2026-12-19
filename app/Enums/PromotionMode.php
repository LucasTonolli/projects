<?php

namespace App\Enums;

/**
 * How a promoted idea's project deals with the active-project limit.
 */
enum PromotionMode: string
{
    /** Activate the new project; fails if the limit is reached. */
    case Activate = 'activate';

    /** Keep the current active project and create the new one as paused. */
    case CreatePaused = 'create_paused';

    /** Pause the current active project and activate the new one. */
    case PauseCurrent = 'pause_current';
}
