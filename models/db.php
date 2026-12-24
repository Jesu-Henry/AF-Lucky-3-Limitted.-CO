<?php
/**
 * AF Lucky 3 Limited Co. - Data Storage Engine
 * Manages atomic JSON persistence in data/ directory
 */

class JsonTable {
    private $filePath;
    private $defaultData;

    public function __construct($tableName, $defaultData = []) {
        $dataDir = __DIR__ . '/../data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        $this->filePath = $dataDir . '/' . $tableName . '.json';
        $this->defaultData = $defaultData;
        $this->init();
    }

    private function init() {
        if (!file_exists($this->filePath)) {
            $this->write($this->defaultData);
        }
    }

    public function read() {
        if (!file_exists($this->filePath)) {
            return $this->defaultData;
        }
        $content = file_get_contents($this->filePath);
        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }

    public function write($data) {
        $tempPath = $this->filePath . '.tmp';
        file_put_contents($tempPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        rename($tempPath, $this->filePath);
        return true;
    }

    public function findAll() {
        return $this->read();
    }

    public function findById($id) {
        $list = $this->read();
        foreach ($list as $item) {
            if (isset($item['id']) && $item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    public function insert($record) {
        $list = $this->read();
        array_unshift($list, $record);
        $this->write($list);
        return $record;
    }

    public function update($id, $updates) {
        $list = $this->read();
        foreach ($list as &$item) {
            if (isset($item['id']) && $item['id'] === $id) {
                $item = array_merge($item, $updates);
                $item['updated_at'] = date('c');
                $this->write($list);
                return $item;
            }
        }
        return null;
    }

    public function delete($id) {
        $list = $this->read();
        $filtered = array_values(array_filter($list, function($item) use ($id) {
            return isset($item['id']) && $item['id'] !== $id;
        }));
        if (count($filtered) !== count($list)) {
            $this->write($filtered);
            return true;
        }
        return false;
    }
}
