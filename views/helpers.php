<?php

require_once __DIR__ . '/../models/Admin.php';

/* Safely escape any dynamic value before displaying it in HTML. */
function viewEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Render HTML <option> elements for dropdown menus. */
function adminOptions($kind) {
    $rows = getAdminOptionRows($kind);

    if ($rows === null) {
        echo '<option disabled>Database unavailable</option>';
        return;
    }

    foreach ($rows as $row) {
        echo '<option value="' . viewEscape($row['id']) . '">';
        echo viewEscape($row['label']);
        echo '</option>';
    }
}

/* Render the Financial Revenue Report HTML from model data. */
function renderRevenueReport($report) {
    if (!empty($report['error'])) {
        if (!empty($report['is_db_error'])) {
            return '<p class="database-error">' . viewEscape($report['error']) . '</p>';
        }
        return viewEscape($report['error']);
    }

    $rows = $report['rows'];
    $html = '<section class="admin-results">';
    $html .= '<h2>Financial Revenue Report</h2>';
    $html .= '<p>' . viewEscape($report['start_date']) . ' to ' . viewEscape($report['end_date']) . '</p>';
    $html .= '<h3>Recorded payment revenue: BDT ' . number_format((float)$report['total'], 2) . '</h3>';
    $html .= '<p>Payment transactions: ' . count($rows) . '</p>';

    if (empty($rows)) {
        $html .= '<p>No recorded payments in this period.</p>';
    } else {
        $html .= '<div class="admin-table-wrap">';
        $html .= '<table class="admin-record-table">';
        $html .= '<tr><th>Payment ID</th><th>Booking ID</th>';
        $html .= '<th>Amount (BDT)</th><th>Method</th><th>Status</th><th>Date</th></tr>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $value) {
                $html .= '<td>' . viewEscape($value) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</table></div>';
    }

    return $html . '</section>';
}

/* Render the default revenue report when the page first loads (GET). */
function adminRevenue($report = null) {
    if ($report === null) {
        $report = getRevenueReportData('this_month');
    }
    return renderRevenueReport($report);
}

/* Render the HTML table for Housekeeping room/history search results. */
function renderSearchResults($result) {
    if (!empty($result['error'])) {
        return viewEscape($result['error']);
    }

    $columns = $result['columns'];
    $rows = $result['rows'];

    $html = '<h3>Search results (' . count($rows) . ')</h3>';
    $html .= '<table border="1"><tr>';

    foreach ($columns as $column) {
        $html .= '<th>' . viewEscape($column) . '</th>';
    }
    $html .= '</tr>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($row as $value) {
            $html .= '<td>' . viewEscape($value) . '</td>';
        }
        $html .= '</tr>';
    }

    return $html . '</table>';
}

/* Render a plain HTML table of records for the current Admin page. */
function adminRecordList($route) {
    $data = getAdminRecordsData($route);
    if ($data === null) {
        return;
    }

    echo '<section class="admin-results">';
    echo '<h2>' . viewEscape($data['title']) . '</h2>';

    if (!empty($data['error'])) {
        echo '<p class="database-error">' . viewEscape($data['error']) . '</p>';
        echo '</section>';
        return;
    }

    $rows = $data['rows'];
    if (empty($rows)) {
        echo '<p>No records found.</p></section>';
        return;
    }

    echo '<p>' . count($rows) . ' records</p>';
    echo '<div class="admin-table-wrap">';
    echo '<table class="admin-record-table">';
    echo '<thead><tr>';

    foreach (array_keys($rows[0]) as $column) {
        echo '<th>' . viewEscape($column) . '</th>';
    }
    echo '</tr></thead><tbody>';

    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $column => $value) {
            if (strpos($column, '(BDT)') !== false) {
                $value = number_format((float)$value, 2) . ' BDT';
            }
            echo '<td>' . viewEscape($value ?? '—') . '</td>';
        }
        echo '</tr>';
    }

    echo '</tbody></table></div>';
    echo '</section>';
}

?>
