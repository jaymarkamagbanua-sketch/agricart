<?php
class SettingModel extends Model {
    protected string $table='settings';
    private static array $cache=[];
    public function get(string $k, $def=null) {
        if(!array_key_exists($k,self::$cache)) {
            $r=$this->db->fetchOne("SELECT setting_value FROM settings WHERE setting_key=?",[$k]);
            self::$cache[$k]=$r?$r['setting_value']:$def;
        }
        return self::$cache[$k];
    }
    public function set(string $k, string $v): void {
        $this->db->query("INSERT INTO settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?",[$k,$v,$v]);
        self::$cache[$k]=$v;
    }
    public function getAll(): array {
        $r=[]; foreach($this->db->fetchAll("SELECT setting_key,setting_value FROM settings") as $row) $r[$row['setting_key']]=$row['setting_value'];
        return $r;
    }
    public function setMany(array $d): void { foreach($d as $k=>$v) $this->set($k,(string)$v); }
}
