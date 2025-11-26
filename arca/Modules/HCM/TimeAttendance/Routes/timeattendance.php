<?php
// Time & Attendance Routes
$routes['/hcm/time/shift/create'] = 'HCM_TimeAttendanceController@createShift';
$routes['/hcm/time/attendance/import'] = 'HCM_TimeAttendanceController@importAttendance';
$routes['/hcm/time/overtime/rules'] = 'HCM_TimeAttendanceController@overtimeRules';
$routes['/hcm/time/timesheet/{employeeId}'] = 'HCM_TimeAttendanceController@timesheet';
?>
