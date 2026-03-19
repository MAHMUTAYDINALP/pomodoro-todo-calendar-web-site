<?php
function getDayProperties($date, $events){
    $dayName = date('D', strtotime($date));
    $daysTR = ['Mon' => 'Pzt', 'Tue' => 'Salı', 'Wed' => 'Çar', 'Thu' => 'Per', 'Fri' => 'Cuma', 'Sat' => 'Cmts', 'Sun' => 'Paz'];
    $dayShort = $daysTR[$dayName] ?? '';
    $isWeekend = in_array($dayName, ['Sat', 'Sun']);
    $hasPublicEvent = false;
    foreach ($events as $key => $event) {
        if ($event['Event_Date'] === $date && $event['User_Id'] === null) {
            $hasPublicEvent = true;
            break;
        }
    }
    return[
        'dayName' =>$dayName,
        'dayShort' => $dayShort,
        'isWeekend' => $isWeekend,
        'hasPublicEvent' => $hasPublicEvent,
        'highlightClass' => ($isWeekend || $hasPublicEvent) ? 'highlight-red' : ''
    ];
}
