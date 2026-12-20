<?php
/**
 * =============================================================================
 *  public/appointments.php — UPCOMING + HISTORY, ADD AN APPOINTMENT
 * =============================================================================
 */

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

allow_methods('GET', 'POST');
$user   = require_auth();
$userId = (int) $user['id'];

$errors = [];
$old    = [];
$status = 200;

if (is_post()) {
    csrf_verify();

    [$errors, $clean] = appointment_validate($userId);

    if (!$errors) {
        appointment_create($userId, $clean);
        flash('success', 'Appointment booked.');
        redirect('appointments.php');
    }

    // Re-show the raw text the user typed (not the converted values), so a
    // mistyped price or date is still there for them to correct.
    $old = [
        'client_id'        => input('client_id'),
        'service'          => input('service'),
        'starts_at'        => input('starts_at'),
        'duration_minutes' => input('duration_minutes'),
        'price'            => input('price'),
        'notes'            => input('notes'),
    ];
    $status = 422;
}

// Both lists come a page at a time. Asking for one row more than we show tells
// us whether there is another page, without a second query to count them.
$upcomingPage = page_from_query('upcoming');
$historyPage  = page_from_query('history');
$upcoming = appointment_upcoming($userId, UPCOMING_PER_PAGE + 1, ($upcomingPage - 1) * UPCOMING_PER_PAGE);
$history  = appointment_history($userId, HISTORY_PER_PAGE + 1, ($historyPage - 1) * HISTORY_PER_PAGE);

// A page past the end (an old bookmark, or its last row was deleted).
if (($upcomingPage > 1 && !$upcoming) || ($historyPage > 1 && !$history)) {
    redirect('appointments.php');
}

// Moving through one list keeps your place in the other.
$upcomingLink = static fn (int $page): string =>
    "appointments.php?upcoming={$page}&history={$historyPage}#upcoming-heading";
$historyLink = static fn (int $page): string =>
    "appointments.php?upcoming={$upcomingPage}&history={$page}#history-heading";

view('pages/appointments', [
    'title'    => 'Appointments',
    'active'   => 'appointments',
    'clients'  => client_all($userId),
    'upcoming' => array_slice($upcoming, 0, UPCOMING_PER_PAGE),
    'history'  => array_slice($history, 0, HISTORY_PER_PAGE),
    'upcomingPager' => [
        'label'   => 'More upcoming appointments',
        'back'    => $upcomingPage > 1 ? [$upcomingLink($upcomingPage - 1), 'Earlier'] : null,
        'forward' => count($upcoming) > UPCOMING_PER_PAGE ? [$upcomingLink($upcomingPage + 1), 'Later'] : null,
    ],
    'historyPager' => [
        'label'   => 'More history',
        'back'    => $historyPage > 1 ? [$historyLink($historyPage - 1), 'Newer'] : null,
        'forward' => count($history) > HISTORY_PER_PAGE ? [$historyLink($historyPage + 1), 'Older'] : null,
    ],
    'errors'   => $errors,
    'old'      => $old,
], 'app', $status);
