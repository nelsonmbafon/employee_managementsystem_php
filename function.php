<?php
function formatDate($date): string {
    $data = trim(string: $data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

1 reference 
function formatDate($date): string{

    return date(format: 'M d, Y', timestamp: strototime(datetime: $date));
}

1 reference
function formatTime($time): string{
    return date(format: 'h:i A', timestamp: strototime(datetime: $time));
}

1 reference
function getstatusBadge($status): array|string{
    $badges = [
        'pending' => '<span class="badge badge -pending" Pending</span>',
        'validated ' => '<span class="badge badge-validated">Validates</span>',
        'rejected' => '<span class="badge badge-rejected">Rejected</span>'
    ];
    return $badge[$status] ??badges;
}