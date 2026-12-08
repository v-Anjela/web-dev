<?php
function grade($mark)
{
    if ($mark >= 70) {
        return "A";
    }
    if ($mark >= 60) {
        return "B";
    }
    if ($mark >= 50) {
        return "C";
    }
    if ($mark >= 40) {
        return "D";
    }
    return "E";
}
