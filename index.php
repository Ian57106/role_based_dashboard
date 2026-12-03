<?php
require_once __DIR__ . '/config/bootstrap.php';
if (!current_user()) redirect('/role_based_dashboard/auth/login.php');
redirect(dashboard_path(current_user()['role_name']));
