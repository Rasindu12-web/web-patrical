<?php
namespace models;

abstract class BaseModel {
    protected static function db(): \PDO { return DB; }
}
