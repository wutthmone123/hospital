<?php
/*
 * shared slidebar component; include this from any page that should show
 * the left-side navigation. It uses session data to determine the current
 * user and their role (admin/doctor/patient).
 *
 * Usage from a page in a subdirectory (e.g. admin/index.php):
 *   <?php
 *       $currentPage = basename(__FILE__);
 *       include __DIR__ . '/../slidebar.php';
 *   ?>
 *
 * The containing page should already have started a session or this file
 * will start one automatically. If you want a different "active" item,
 * set $currentPage before including this file (for example, 'doctors.php').
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// make sure database is available for name lookups
if (!isset($database)) {
    include __DIR__ . '/connection.php';
}

$usertype = $_SESSION['usertype'] ?? '';
$useremail = $_SESSION['user'] ?? '';
$username = '';

switch ($usertype) {
    case 'a':
        $username = 'Admin';
        break;
    case 'd':
        $row = $database->query("select * from doctor where docemail='$useremail'");
        if ($row && $row->num_rows) {
            $username = $row->fetch_assoc()['docname'];
        }
        break;
    case 'p':
        $row = $database->query("select * from patient where patemail='$useremail'");
        if ($row && $row->num_rows) {
            $username = $row->fetch_assoc()['patname'];
        }
        break;
}

// helper to mark active menu item
function sb_active($name) {
    global $currentPage;
    if (isset($currentPage) && strpos($currentPage, $name) !== false) {
        return ' menu-active non-style-link-menu-active';
    }
    return '';
}

?>
<div class="menu">
    <table class="menu-container" border="0">
        <tr>
            <td style="padding:10px" colspan="2">
                <table border="0" class="profile-container">
                    <tr>
                        <td width="30%" style="padding-left:20px">
                            <img src="<?php echo ($usertype=='a' ? '../img/user.png' : '../img/user.png'); ?>" alt="" width="100%" style="border-radius:50%">
                        </td>
                        <td style="padding:0px;margin:0px;">
                            <p class="profile-title"><?php echo htmlspecialchars(substr($username,0,13)); ?><?php echo strlen($username)>13 ? '..' : ''; ?></p>
                            <p class="profile-subtitle"><?php echo htmlspecialchars(substr($useremail,0,22)); ?><?php echo strlen($useremail)>22 ? '..' : ''; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <a href="../logout.php" class="logout-btn btn-primary-soft btn">Log out</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <?php if ($usertype == 'a'): ?>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-dashbord<?php echo sb_active('index'); ?>">
                    <a href="index.php" class="non-style-link-menu<?php echo sb_active('index'); ?>"><div><p class="menu-text">Dashboard</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor<?php echo sb_active('doctor'); ?>">
                    <a href="doctors.php" class="non-style-link-menu<?php echo sb_active('doctor'); ?>"><div><p class="menu-text">Doctors</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-schedule<?php echo sb_active('schedule'); ?>">
                    <a href="schedule.php" class="non-style-link-menu<?php echo sb_active('schedule'); ?>"><div><p class="menu-text">Schedule</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment<?php echo sb_active('appointment'); ?>">
                    <a href="appointment.php" class="non-style-link-menu<?php echo sb_active('appointment'); ?>"><div><p class="menu-text">Appointment</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-patient<?php echo sb_active('patient'); ?>">
                    <a href="patient.php" class="non-style-link-menu<?php echo sb_active('patient'); ?>"><div><p class="menu-text">Patients</p></div></a>
                </td>
            </tr>
        <?php elseif ($usertype == 'd'): ?>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-dashbord<?php echo sb_active('index'); ?>">
                    <a href="index.php" class="non-style-link-menu<?php echo sb_active('index'); ?>"><div><p class="menu-text">Dashboard</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment<?php echo sb_active('appointment'); ?>">
                    <a href="appointment.php" class="non-style-link-menu<?php echo sb_active('appointment'); ?>"><div><p class="menu-text">My Appointments</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-session<?php echo sb_active('schedule'); ?>">
                    <a href="schedule.php" class="non-style-link-menu<?php echo sb_active('schedule'); ?>"><div><p class="menu-text">My Sessions</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-patient<?php echo sb_active('patient'); ?>">
                    <a href="patient.php" class="non-style-link-menu<?php echo sb_active('patient'); ?>"><div><p class="menu-text">My Patients</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings<?php echo sb_active('settings'); ?>">
                    <a href="settings.php" class="non-style-link-menu<?php echo sb_active('settings'); ?>"><div><p class="menu-text">Settings</p></div></a>
                </td>
            </tr>
        <?php elseif ($usertype == 'p'): ?>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-dashbord<?php echo sb_active('index'); ?>">
                    <a href="index.php" class="non-style-link-menu<?php echo sb_active('index'); ?>"><div><p class="menu-text">Dashboard</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor<?php echo sb_active('doctors'); ?>">
                    <a href="doctors.php" class="non-style-link-menu<?php echo sb_active('doctors'); ?>"><div><p class="menu-text">Doctors</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment<?php echo sb_active('appointment'); ?>">
                    <a href="appointment.php" class="non-style-link-menu<?php echo sb_active('appointment'); ?>"><div><p class="menu-text">Appointment</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-schedule<?php echo sb_active('schedule'); ?>">
                    <a href="schedule.php" class="non-style-link-menu<?php echo sb_active('schedule'); ?>"><div><p class="menu-text">My Sessions</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings<?php echo sb_active('settings'); ?>">
                    <a href="settings.php" class="non-style-link-menu<?php echo sb_active('settings'); ?>"><div><p class="menu-text">Settings</p></div></a>
                </td>
            </tr>
        <?php endif; ?>
    </table>
</div>
