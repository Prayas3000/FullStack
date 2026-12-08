
<?php

// Function 1: Format the course duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    }

    return $weeks . " weeks";
}


// Function 2: Get courses by their level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function($course) use ($level) {
        return strtolower($course["category"]["Level"]) === strtolower($level);
    });
}


// Function 3: Get course summaries
function getCourseSummaries($courses) {
    return array_map(function($course) {
        return $course["title"] . " (" . $course["category"]["Length"] . ")";
    }, $courses);
}


// Function 4: Calculate the total duration of all courses
function getTotalWeeks($courses) {
    return array_reduce($courses, function($total, $course) {
        return $total + (int) $course["category"]["Length"];
    }, 0);
}

?>
