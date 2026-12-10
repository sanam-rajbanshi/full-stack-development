<?php
/**
 * Format a number of weeks as readable text.
 * Example: 1 becomes "1 week"; 6 becomes "6 weeks".
 */
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/** Return only courses whose nested category Level matches the requested level. */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/** Build a list such as "Web Development Basics (6 weeks)". */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

/** Add the numeric week value from every course and return one total. */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
