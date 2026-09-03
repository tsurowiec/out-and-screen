<?php

return [
    /*
     * Which months count as the summer holidays, when every tenant's vacation
     * allowance applies instead of the weekday/weekend split. This is a fixed
     * school calendar fact, not something that varies per tenant — the
     * weekday/weekend/vacation minute allowances themselves now live on each
     * tenant (see App\Models\Tenant) instead of here.
     */
    'limits' => [
        'holiday_months' => [7, 8],
    ],

    /*
     * The window each day's timeline chart covers, as hours of the day.
     */
    'day_start_hour' => 6,
    'day_end_hour' => 22,

    /*
     * How many days (including today) the dashboard charts show.
     */
    'days_shown' => 7,

    /*
     * Durations offered as quick-add buttons, in minutes.
     */
    'quick_durations' => [15, 30, 60],

    /*
     * Durations offered to extend a session that is already running, in minutes.
     */
    'extend_durations' => [5, 10, 15],
];
