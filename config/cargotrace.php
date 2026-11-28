<?php

return [
    // Batas atas severity LOW (jam). Batas MEDIUM->HIGH mengikuti system_settings.delay_threshold_hours.
    'low_max_hours' => (int) env('CARGOTRACE_LOW_MAX_HOURS', 6),
];
