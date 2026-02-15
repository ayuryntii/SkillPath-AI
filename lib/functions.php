<?php
function sanitize($data) {
return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
function redirect($url) {
    global $BASE_PATH;
    $base = defined('BASE_URL') ? BASE_URL : ($BASE_PATH ?? '');
    // If URL is relative, prepend base
    if (!preg_match('~^(https?://|//)~', $url) && !str_starts_with($url, '/')) {
        $url = rtrim($base, '/') . '/' . ltrim($url, '/');
    }
    header("Location: " . $url);
    exit();
}
function showAlert($message, $type = 'danger') {
$safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
$safeMessage
<button type='button' class='btn-close' data-bs-dismiss='alert'></button>
</div>";
}
function isLoggedIn() {
return isset($_SESSION['user_id']);
}
function getUserRole() {
return $_SESSION['role'] ?? null;
}
//=== NEW: CSRF Functions===
function generateCSRFToken() {
if (empty($_SESSION['csrf_token'])) {
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
return $_SESSION['csrf_token'];
}
function validateCSRFToken($token) {
return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
function validatePassword($password, $enabled = true) {
// If validation is disabled, always return valid
if (!$enabled) {
return []; // Always valid when disabled
}
$errors = [];
if (strlen($password) < 8) {
$errors[] = "Password must be at least 8 characters.";
}
if (!preg_match('/[A-Z]/', $password)) {
$errors[] = "Password must contain at least one uppercase letter.";
}
if (!preg_match('/[a-z]/', $password)) {
$errors[] = "Password must contain at least one lowercase letter.";
}
if (!preg_match('/[0-9]/', $password)) {
$errors[] = "Password must contain at least one number.";
}
return $errors; // empty array = valid
}
function userCanAccess($allowedRoles = ['admin']) {
if (!isset($_SESSION['user_id'])) {
return false;
}
$userRole = $_SESSION['role'] ?? '';
return in_array($userRole, $allowedRoles);
}
/**
* Show access denied page with error message
* @param array $allowedRoles List of roles allowed to access the module
*/
function showAccessDenied($allowedRoles = ['admin']) {
$roleLabels = getRoleLabels(); // Now loaded from menu.json via config functions
$allowedLabels = array_map(fn($r) => $roleLabels[$r] ?? $r, $allowedRoles);
$allowedText = implode(' atau ', $allowedLabels);
include __DIR__ . '/../views/header.php';
include __DIR__ . '/../views/topnav.php';
?>
<div class="container-fluid">
<div class="row">
<?php include __DIR__ . '/../views/sidebar.php'; ?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
<div class="alert alert-danger">
<h4>ðŸ’’ Akses Ditolak</h4>
<p>
Halaman ini hanya dapat diakses oleh: <strong><?= htmlspecialchars($allowedText) ?></strong>.
</p>
<p>
Anda login sebagai <strong><?= htmlspecialchars(getRoleLabel($_SESSION['role'] ?? 'user')) ?></strong>.
</p>
<a href="../<?= htmlspecialchars($_SESSION['role'] ?? 'login') ?>/index.php"
class="btn btn-primary">
Kembali ke Dashboard
</a>
</div>
</main>
</div>
</div>
<?php
include __DIR__ . '/../views/footer.php';
exit();
}
function requireRoleAccess($allowedRoles = ['admin', 'dosen'], $redirectUrl = null) {
if (!userCanAccess($allowedRoles)) {
if ($redirectUrl) {
redirect($redirectUrl);
} else {
showAccessDenied($allowedRoles);
}
}
}
function loadMenuConfig() {
$configFile = __DIR__ . '/../config/menu.json';
if (file_exists($configFile)) {
$jsonContent = file_get_contents($configFile);
return json_decode($jsonContent, true) ?: [];
}
return [];
}
function getRoleLabel($role) {
$menuConfig = loadMenuConfig();
return $menuConfig['roles'][$role]['label'] ?? $role;
}
/**
* Get all role labels
*/
function getRoleLabels() {
$menuConfig = loadMenuConfig();
$labels = [];
foreach ($menuConfig['roles'] as $role => $config) {
$labels[$role] = $config['label'];
}
return $labels;
}
function getAllowedRolesForModule($moduleName) {
$menuConfig = loadMenuConfig();
return $menuConfig['modules'][$moduleName]['allowed_roles'] ?? ['admin']; // default to admin if not found
}
/**
* Check if current user can access a specific module
*/
function userCanAccessModule($moduleName) {
if (!isset($_SESSION['user_id'])) {
return false;
}
$userRole = $_SESSION['role'] ?? '';
$allowedRoles = getAllowedRolesForModule($moduleName);
return in_array($userRole, $allowedRoles);
}
/**
* Require role access for a specific module
*/
function requireModuleAccess($moduleName, $redirectUrl = null) {
$allowedRoles = getAllowedRolesForModule($moduleName);
if (!userCanAccessModule($moduleName)) {
if ($redirectUrl) {
redirect($redirectUrl);
} else {
showAccessDenied($allowedRoles);
}
}
}
function base_url($path = '') {
$url = BASE_URL . '/' . $path;
return $url;
}
// helpers/form_helper.php
function dropdownFromTable($table, $value_field = 'id', $label_field = 'name',
$selected = '', $name = '', $placeholder = '-- Pilih --',
$order_by = '', $where = '') {
// Use global connection from config/database.php
global $conn;
// Validate/sanitize identifiers (basic protection)
// In real apps, whitelist allowed tables/columns!
$value_field = str_replace('`', '', $value_field);
$label_field = str_replace('`', '', $label_field);
$table       = str_replace('`', '', $table);
if ($order_by) {
$order_by = str_replace('`', '', $order_by);
}
// Build query
$sql = "SELECT `$value_field`, `$label_field` FROM `$table`";
if ($where) {
// ⚠️ WARNING: $where must be trusted or pre-sanitized!
$sql .= " WHERE $where";
}
$sql .= $order_by
? " ORDER BY `$order_by`"
: " ORDER BY `$label_field` ASC";
$result = mysqli_query($conn, $sql);
$html = '<select name="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" class="form-control">';
$html .= '<option value="">' . htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8') . '</option>';
if ($result && mysqli_num_rows($result) > 0) {
while ($row = mysqli_fetch_assoc($result)) {
$value = htmlspecialchars($row[$value_field], ENT_QUOTES, 'UTF-8');
$label = htmlspecialchars($row[$label_field], ENT_QUOTES, 'UTF-8');
$selected_attr = ($row[$value_field] == $selected) ? 'selected' : '';
$html .= "<option value=\"$value\" $selected_attr>$label</option>";
}
} else {
$html .= '<option value="">-- Tidak ada data --</option>';
}
$html .= '</select>';
return $html;
}
// helpers/db_helper.php (or add to existing helper file)
function getFieldValue($table, $field, $where_field, $where_value) {
global $conn;
// Basic sanitization: remove backticks to avoid injection in identifiers
$table = str_replace('`', '', $table);
$field = str_replace('`', '', $field);
$where_field = str_replace('`', '', $where_field);
// Use prepared statement via mysqli to prevent SQL injection
$sql = "SELECT `$field` FROM `$table` WHERE `$where_field` = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
error_log("SQL prepare error: " . mysqli_error($conn));
return null;
}
// Determine the type for bind_param (assume string unless numeric)
$type = is_int($where_value) || is_float($where_value) ? 'd' : 's';
mysqli_stmt_bind_param($stmt, $type, $where_value);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_row($result);
mysqli_stmt_close($stmt);
return $row ? $row[0] : null;
}
// helpers/db_helper.php
/**
* Sum a field from a detail table and update the master total automatically.
*
* @param mysqli $conn             Database connection
* @param string $detail_table     Detail table name (e.g., 'penjualan_detail')
* @param string $sum_field        Field to sum in detail table (e.g., 'subtotal')
* @param string $detail_fk_field  Foreign key in detail table (e.g., 'penjualan_id')
* @param string $master_table     Master table name (e.g., 'penjualan')
* @param string $master_pk_field  Primary key in master table (e.g., 'id')
* @param string $master_total_field Field in master to update (e.g., 'total_bayar')
* @param mixed  $master_id        The master record ID
* @return bool                    True on success, false on failure
*/
function updateMasterTotalFromDetail(
$conn,
$detail_table,
$sum_field,
$detail_fk_field,
$master_table,
$master_pk_field,
$master_total_field,
$master_id
) {
// Sanitize identifiers (remove backticks to prevent injection in names)
$detail_table      = str_replace('`', '', $detail_table);
$sum_field         = str_replace('`', '', $sum_field);
$detail_fk_field   = str_replace('`', '', $detail_fk_field);
$master_table      = str_replace('`', '', $master_table);
$master_pk_field   = str_replace('`', '', $master_pk_field);
$master_total_field = str_replace('`', '', $master_total_field);
// Step 1: Calculate the sum from detail table
$sql_sum = "SELECT COALESCE(SUM(`$sum_field`), 0) AS total
FROM `$detail_table`
WHERE `$detail_fk_field` = ?";
$stmt_sum = mysqli_prepare($conn, $sql_sum);
if (!$stmt_sum) {
error_log("updateMasterTotalFromDetail (SUM) prepare error: " . mysqli_error($conn));
return false;
}
$type = is_int($master_id) || is_float($master_id) ? 'd' : 's';
mysqli_stmt_bind_param($stmt_sum, $type, $master_id);
mysqli_stmt_execute($stmt_sum);
$result = mysqli_stmt_get_result($stmt_sum);
$row = mysqli_fetch_assoc($result);
$total = (float)($row['total'] ?? 0.0);
mysqli_stmt_close($stmt_sum);
// Step 2: Update master table
$sql_update = "UPDATE `$master_table`
SET `$master_total_field` = ?
WHERE `$master_pk_field` = ?";
$stmt_update = mysqli_prepare($conn, $sql_update);
if (!$stmt_update) {
error_log("updateMasterTotalFromDetail (UPDATE) prepare error: " . mysqli_error($conn));
return false;
}
mysqli_stmt_bind_param($stmt_update, "d" . $type, $total, $master_id);
$success = mysqli_stmt_execute($stmt_update);
mysqli_stmt_close($stmt_update);
return $success;
}
/**
 * Get SVG Icon for Sidebar
 */
function getIconSvg($name) {
    switch ($name) {
        case 'layout-dashboard':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>';
        case 'users':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
        case 'settings':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>';
        case 'clipboard-list':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>';
        case 'file-text':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>';
        case 'help-circle':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
        case 'graduation-cap':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>';
        case 'user':
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
        default:
            return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>';
    }
}
?>
