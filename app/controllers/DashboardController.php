<?php
class DashboardController
{
    static function index()
    {
        require_login();
        view('dashboard', ['stats' => Subscription::stats(), 'soon' => Subscription::expiringSoon()]);
    }
}
