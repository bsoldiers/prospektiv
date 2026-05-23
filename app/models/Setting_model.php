<?php

class Setting_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllSettings()
    {
        $this->db->query('SELECT * FROM global_settings');
        $results = $this->db->resultSet();
        
        $settings = [];
        foreach($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function updateSetting($key, $value)
    {
        $this->db->query('UPDATE global_settings SET setting_value = :value WHERE setting_key = :key');
        $this->db->bind('value', $value);
        $this->db->bind('key', $key);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
