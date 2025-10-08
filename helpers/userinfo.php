<?php
// helpers/UserInfo.php

function getLoggedInUsername(): string {
    return $_SESSION['user']['username'] ?? 'Guest';
}
