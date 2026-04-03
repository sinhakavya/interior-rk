<?php
/* =============================================
   RK Interiors - Helper Functions
   ============================================= */

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function getStatusBadge($status) {
    $badges = [
        'new' => ['class' => 'status-new', 'text' => 'New'],
        'contacted' => ['class' => 'status-contacted', 'text' => 'Contacted'],
        'closed' => ['class' => 'status-closed', 'text' => 'Closed']
    ];
    
    $status = $badges[$status] ?? $badges['new'];
    return "<span class='status-badge {$status['class']}'>{$status['text']}</span>";
}

function formatDate($date) {
    return date('d M Y, h:i A', strtotime($date));
}

function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function buildQueryString($params = [], $remove = []) {
    $current = $_GET;
    foreach ($remove as $key) {
        unset($current[$key]);
    }
    $current = array_merge($current, $params);
    return $current ? '?' . http_build_query($current) : '';
}