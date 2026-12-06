<?php

function formatDuration($weeks) {
    if ($weeks === 1) {
        return "1 week";
    } else {
        return "$weeks weeks";
    }
}

function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        function($course) use ($level) {
            return $course["level"] === $level;
        }
    );
}

function getCourseSummaries($courses) {
    return array_map(
        function($course) {
            return $course["title"] . " (" .
                formatDuration((int) $course["duration"]) . ")";
        },
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        function($total, $course) {
            return $total + (int) $course["duration"];
        },
        0
    );
}