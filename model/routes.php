<?php
class Rout{
    static public function ctrRout(){
        $server = $_ENV['DB_HTTP_HOST'];
        if ($_SERVER['HTTP_HOST'] === $server ) { return "http://roo-sys.local/"; }
        else { return "https://roo-sys.apponlinecol.com/"; }
    }
}   