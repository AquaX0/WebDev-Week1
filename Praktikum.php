<?php
function merge(&$nums1, $m, $nums2, $n) {
    $i = $m - 1;        // last valid element in nums1
    $j = $n - 1;        // last element in nums2
    $k = $m + $n - 1;   // last position in nums1

    // Merge from the back
    while ($i >= 0 && $j >= 0) {
        if ($nums1[$i] > $nums2[$j]) {
            $nums1[$k] = $nums1[$i];
            $i--;
        } else {
            $nums1[$k] = $nums2[$j];
            $j--;
        }
        $k--;
    }

    // If nums2 still has elements
    while ($j >= 0) {
        $nums1[$k] = $nums2[$j];
        $j--;
        $k--;
    }
}

/* ============================
      UNDERLINE FORMATTER
   ============================ */
function formatArray($arr, $m) {
    $result = [];
    foreach ($arr as $i => $val) {
        $result[] = ($i < $m) ? "<u>{$val}</u>" : (string)$val;
    }
    return "[" . implode(", ", $result) . "]";
}

/* ============================
           TEST CASES
   ============================ */
function testCase($nums1, $m, $nums2, $n) {
    echo "nums1 = [" . implode(", ", $nums1) . "], m = $m<br>";
    echo "nums2 = [" . implode(", ", $nums2) . "], n = $n<br>";

    merge($nums1, $m, $nums2, $n);

    echo "Output: " . formatArray($nums1, $m) . "<br><br>";
}

echo "<b>Example 1:</b><br>";
testCase([1,2,3,0,0,0], 3, [2,5,6], 3);

echo "<b>Example 2:</b><br>";
testCase([1], 1, [], 0);

echo "<b>Example 3:</b><br>";
testCase([0], 0, [1], 1);
?>
