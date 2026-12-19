<?php 

namespace App;

use App\Logger;
use SimpleXMLElement;

class XmlLogger extends Logger {
    protected function format(string $message): string {
        $xml = new SimpleXMLElement('<log/>');
        $xml->addChild('timestamp', date('c'));
        $xml->addChild('message', htmlspecialchars($message));
        return $xml->asXML();
    }
}
