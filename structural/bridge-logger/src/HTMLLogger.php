<?php 

namespace App;

use App\Logger;

class HTMLLogger extends Logger {
    protected function format(string $message): string {
        return "<div class='log-entry'><span class='timestamp'>" .
               date('Y-m-d H:i:s') . "</span>: <span class='message'>" .
               htmlspecialchars($message) . "</span></div>";
    }
}
