<?php
require_once __DIR__ . '/../core/bootstrap.php';

if (Auth::check()) {
    logActivity(Auth::id(), 'logout', 'تسجيل خروج');
}
Auth::logout();
Session::flash('success', 'تم تسجيل الخروج بنجاح');
redirect('../index.php');